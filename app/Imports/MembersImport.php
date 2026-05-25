<?php

namespace App\Imports;

use App\Models\Association;
use App\Models\Commission;
use App\Models\User;
use App\Services\MembershipNumberGenerator;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

/**
 * Import de membres depuis un fichier Excel/CSV.
 *
 * Colonnes attendues (en-tête, ordre libre) :
 *   prenom, nom, telephone, email, commission, statut, role
 *
 * - commission : nom EXACT d'une commission existante (sinon ignoré)
 * - statut     : active | late | suspended (défaut : active)
 * - role       : member | moderator (défaut : member)
 *
 * Retourne un rapport détaillé : créés, doublons, erreurs.
 */
class MembersImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    use Importable;

    public array $report = [
        'created' => 0,
        'skipped' => 0,
        'errors'  => [], // [ ['row' => 2, 'reason' => '...'] ]
    ];

    public function __construct(
        private readonly Association $association,
        private readonly MembershipNumberGenerator $numbers,
    ) {}

    public function chunkSize(): int
    {
        return 500;
    }

    public function collection(Collection $rows): void
    {
        // Cache des commissions de cette asso (par nom lowercase)
        $commissionsByName = Commission::where('association_id', $this->association->id)
            ->get()->keyBy(fn ($c) => mb_strtolower($c->name));

        foreach ($rows as $i => $row) {
            $rowNum = $i + 2; // +1 for 0-index, +1 for heading row

            try {
                $firstName = trim((string) ($row['prenom'] ?? $row['first_name'] ?? ''));
                $lastName  = trim((string) ($row['nom'] ?? $row['last_name'] ?? ''));
                $phoneRaw  = (string) ($row['telephone'] ?? $row['phone'] ?? '');
                $email     = trim((string) ($row['email'] ?? '')) ?: null;
                $commName  = trim((string) ($row['commission'] ?? ''));
                $statusRaw = trim((string) ($row['statut'] ?? $row['status'] ?? 'active'));
                $roleRaw   = trim((string) ($row['role'] ?? 'member'));

                // Validation minimale
                if (! $firstName || ! $lastName) {
                    $this->report['errors'][] = ['row' => $rowNum, 'reason' => 'Prénom et nom requis'];
                    continue;
                }
                if (! $phoneRaw) {
                    $this->report['errors'][] = ['row' => $rowNum, 'reason' => 'Téléphone requis'];
                    continue;
                }

                $phone = PhoneNormalizer::normalize($phoneRaw);
                if (! $phone) {
                    $this->report['errors'][] = ['row' => $rowNum, 'reason' => "Téléphone invalide : {$phoneRaw}"];
                    continue;
                }

                // Doublon par téléphone (anti-import double)
                if (User::where('phone', $phone)->exists()) {
                    $this->report['skipped']++;
                    continue;
                }

                $status = in_array($statusRaw, ['active', 'late', 'suspended'], true) ? $statusRaw : 'active';
                $role   = in_array($roleRaw, ['member', 'moderator'], true) ? $roleRaw : 'member';

                $commissionId = null;
                if ($commName) {
                    $comm = $commissionsByName->get(mb_strtolower($commName));
                    if ($comm) {
                        $commissionId = $comm->id;
                    } else {
                        // Commission introuvable : on importe quand même mais on log
                        $this->report['errors'][] = ['row' => $rowNum, 'reason' => "Commission inconnue : {$commName} (membre importé sans commission)"];
                    }
                }

                $member = User::create([
                    'association_id'    => $this->association->id,
                    'name'              => trim("{$firstName} {$lastName}"),
                    'first_name'        => $firstName,
                    'last_name'         => $lastName,
                    'phone'             => $phone,
                    'email'             => $email,
                    'password'          => Hash::make(Str::random(32)),
                    'commission_id'     => $commissionId,
                    'membership_status' => $status,
                    'is_active'         => true,
                    'email_verified_at' => now(),
                    'membership_number' => $this->numbers->nextFor($this->association),
                ]);
                $member->syncRoles([$role]);
                $this->report['created']++;
            } catch (\Throwable $e) {
                $this->report['errors'][] = ['row' => $rowNum, 'reason' => $e->getMessage()];
            }
        }
    }
}
