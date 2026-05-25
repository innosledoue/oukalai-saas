<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\AccountingEntry;
use App\Models\Establishment;
use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Orchestre les opérations critiques de vente.
 *
 * RESPONSABILITÉS :
 *   - checkout()  : transforme un panier en vente payée (déduit stock, calcule
 *                   totaux, crée mouvements + entrée compta) en transaction atomique
 *   - cancel()    : annule une vente, restaure le stock, retire l'entrée compta
 *
 * INVARIANTS :
 *   - Toute mutation est transactionnelle (DB::transaction)
 *   - Les ingrédients sont verrouillés en SELECT FOR UPDATE pour éviter les races
 *   - Si un seul ingrédient manque → rollback complet, levée d'exception
 *   - Snapshot du prix et du nom dans sale_items (immuable même si menu_item change)
 */
class SaleService
{
    /**
     * @param  array<int, array{menu_item_id:int, qty:int, notes?:?string}>  $lines
     * @param  array{
     *   payment_method:string, payment_ref?:?string,
     *   table_number?:?string, customer_name?:?string, notes?:?string,
     * }  $payment
     */
    public function checkout(
        Establishment $establishment,
        User $cashier,
        array $lines,
        array $payment,
    ): Sale {
        if (count($lines) === 0) {
            throw new \InvalidArgumentException('Le panier est vide.');
        }

        return DB::transaction(function () use ($establishment, $cashier, $lines, $payment) {
            // 1) Charger les plats demandés + leurs recettes + ingrédients
            $menuItemIds = collect($lines)->pluck('menu_item_id')->unique()->values();
            $menuItems = MenuItem::query()
                ->withoutGlobalScopes()                   // on est en logique service, scope manuel
                ->where('establishment_id', $establishment->id)
                ->whereIn('id', $menuItemIds)
                ->with(['recipes.ingredient'])
                ->get()
                ->keyBy('id');

            // 2) Calculer la demande totale par ingrédient (multi-lignes possibles)
            $demand = []; // [ingredient_id => qty totale demandée]
            foreach ($lines as $l) {
                $item = $menuItems->get($l['menu_item_id']);
                if (! $item) {
                    throw new \InvalidArgumentException("Plat #{$l['menu_item_id']} introuvable dans cet établissement.");
                }
                foreach ($item->recipes as $r) {
                    $demand[$r->ingredient_id] = ($demand[$r->ingredient_id] ?? 0) + ((float) $r->qty * (int) $l['qty']);
                }
            }

            // 3) Verrouiller et vérifier les ingrédients en une passe
            $ingredients = Ingredient::query()
                ->withoutGlobalScopes()
                ->where('establishment_id', $establishment->id)
                ->whereIn('id', array_keys($demand))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $missing = [];
            foreach ($demand as $ingId => $needed) {
                $ing = $ingredients->get($ingId);
                if (! $ing) {
                    $missing[] = ['ingredient_id' => $ingId, 'ingredient_name' => "#{$ingId}",
                                  'needed' => $needed, 'available' => 0];
                    continue;
                }
                if ((float) $ing->current_stock + 1e-9 < $needed) {
                    $missing[] = [
                        'ingredient_id'   => $ing->id,
                        'ingredient_name' => $ing->name,
                        'needed'          => $needed,
                        'available'       => (float) $ing->current_stock,
                    ];
                }
            }
            if (count($missing) > 0) {
                throw InsufficientStockException::for($missing);
            }

            // 4) Créer l'entête de vente (totaux calculés ensuite)
            $sale = Sale::create([
                'establishment_id' => $establishment->id,
                'cashier_id'       => $cashier->id,
                'reference'        => Sale::nextReference($establishment->id),
                'status'           => 'paid',
                'payment_method'   => $payment['payment_method'],
                'payment_ref'      => $payment['payment_ref']    ?? null,
                'table_number'     => $payment['table_number']   ?? null,
                'customer_name'    => $payment['customer_name']  ?? null,
                'notes'            => $payment['notes']          ?? null,
                'paid_at'          => now(),
            ]);

            // 5) Créer les sale_items (snapshot nom + prix)
            $subtotal = 0.0;
            foreach ($lines as $l) {
                $item       = $menuItems->get($l['menu_item_id']);
                $qty        = max(1, (int) $l['qty']);
                $unitPrice  = (float) $item->price;
                $lineTotal  = round($qty * $unitPrice, 2);
                $subtotal  += $lineTotal;

                SaleItem::create([
                    'sale_id'      => $sale->id,
                    'menu_item_id' => $item->id,
                    'item_name'    => $item->name,
                    'qty'          => $qty,
                    'unit_price'   => $unitPrice,
                    'line_total'   => $lineTotal,
                    'notes'        => $l['notes'] ?? null,
                ]);
            }

            // 6) Décrémenter le stock + créer 1 mouvement OUT par ingrédient consommé
            foreach ($demand as $ingId => $needed) {
                $ing = $ingredients->get($ingId);
                $newStock = round((float) $ing->current_stock - $needed, 3);
                $ing->current_stock = $newStock;
                $ing->save();

                StockMovement::create([
                    'establishment_id' => $establishment->id,
                    'ingredient_id'    => $ing->id,
                    'type'             => 'out',
                    'qty'              => round($needed, 3),
                    'unit_cost'        => (float) $ing->avg_cost,
                    'stock_after'      => $newStock,
                    'reason'           => "Vente {$sale->reference}",
                    'ref_type'         => Sale::class,
                    'ref_id'           => $sale->id,
                    'user_id'          => $cashier->id,
                ]);
            }

            // 7) Calculer TVA, service, total (TTC) puis mettre à jour la vente
            $vatRate     = (float) $establishment->vat_rate;
            $serviceRate = (float) $establishment->service_rate;
            $vatAmount     = round($subtotal * $vatRate / 100, 2);
            $serviceAmount = round($subtotal * $serviceRate / 100, 2);
            $total         = round($subtotal + $vatAmount + $serviceAmount, 2);

            $sale->update([
                'subtotal'       => round($subtotal, 2),
                'vat_amount'     => $vatAmount,
                'service_amount' => $serviceAmount,
                'total'          => $total,
            ]);

            // 8) Créer l'entrée comptable income
            AccountingEntry::create([
                'establishment_id' => $establishment->id,
                'user_id'          => $cashier->id,
                'occurred_on'      => now()->toDateString(),
                'type'             => 'income',
                'category'         => 'Vente comptoir',
                'label'            => "Vente {$sale->reference}",
                'amount'           => $total,
                'payment_method'   => $payment['payment_method'],
                'ref_type'         => Sale::class,
                'ref_id'           => $sale->id,
            ]);

            return $sale->fresh(['items', 'cashier']);
        });
    }

    /**
     * Annule une vente : restaure le stock (mouvement IN compensatoire),
     * supprime l'entrée comptable, marque la vente cancelled.
     */
    public function cancel(Sale $sale, User $by, ?string $reason = null): Sale
    {
        if ($sale->status === 'cancelled') {
            return $sale;
        }

        DB::transaction(function () use ($sale, $by, $reason) {
            // Recharger les mouvements OUT liés à cette vente, regroupés par ingrédient
            $movements = StockMovement::query()
                ->withoutGlobalScopes()
                ->where('ref_type', Sale::class)
                ->where('ref_id', $sale->id)
                ->where('type', 'out')
                ->get();

            foreach ($movements as $m) {
                /** @var Ingredient $ing */
                $ing = Ingredient::query()
                    ->withoutGlobalScopes()
                    ->lockForUpdate()
                    ->findOrFail($m->ingredient_id);

                $newStock = round((float) $ing->current_stock + (float) $m->qty, 3);
                $ing->current_stock = $newStock;
                $ing->save();

                StockMovement::create([
                    'establishment_id' => $sale->establishment_id,
                    'ingredient_id'    => $ing->id,
                    'type'             => 'in',
                    'qty'              => $m->qty,
                    'unit_cost'        => $m->unit_cost,
                    'stock_after'      => $newStock,
                    'reason'           => "Annulation vente {$sale->reference}",
                    'ref_type'         => Sale::class,
                    'ref_id'           => $sale->id,
                    'user_id'          => $by->id,
                ]);
            }

            // Supprimer l'entrée compta (ou créer une contre-passation — choix simple ici)
            AccountingEntry::where('ref_type', Sale::class)
                ->where('ref_id', $sale->id)
                ->delete();

            $sale->update([
                'status'              => 'cancelled',
                'cancelled_at'        => now(),
                'cancellation_reason' => $reason,
            ]);
        });

        return $sale->refresh();
    }
}
