<?php

namespace App\Models\Concerns;

use App\Models\Scopes\AssociationScope;

/**
 * Trait à utiliser sur toute entité multi-tenant.
 *
 * Applique automatiquement un global scope qui filtre par
 * association_id = user courant (sauf super_admin).
 * Pré-remplit également association_id lors de la création.
 */
trait BelongsToAssociation
{
    protected static function bootBelongsToAssociation(): void
    {
        static::addGlobalScope(new AssociationScope);

        static::creating(function ($model) {
            if (empty($model->association_id) && auth()->check() && auth()->user()->association_id) {
                $model->association_id = auth()->user()->association_id;
            }
        });
    }
}
