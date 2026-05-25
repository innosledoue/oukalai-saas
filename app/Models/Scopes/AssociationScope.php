<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope multi-tenant : restreint les queries à l'association
 * du user courant. Les super_admin OUKALAI voient tout.
 */
class AssociationScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $user = auth()->user();

        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return;
        }

        if ($user->association_id) {
            $builder->where($model->getTable() . '.association_id', $user->association_id);
        }
    }
}
