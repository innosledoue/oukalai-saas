<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

/**
 * Export Excel des membres avec filtres optionnels.
 * Mappe chaque user vers une ligne tabulaire (sans données techniques).
 */
class MembersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private readonly int $associationId,
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return User::query()
            ->where('association_id', $this->associationId)
            ->with('commission:id,name', 'roles:id,name')
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['admin', 'moderator', 'member']))
            ->when($this->filters['status'] ?? null, fn ($q, $v) => $q->where('membership_status', $v))
            ->when($this->filters['commission_id'] ?? null, fn ($q, $v) => $q->where('commission_id', $v))
            ->when($this->filters['role'] ?? null, fn ($q, $v) => $q->whereHas('roles', fn ($r) => $r->where('name', $v)))
            ->when($this->filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('phone', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%")
                       ->orWhere('membership_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name');
    }

    public function headings(): array
    {
        return ['N° adhésion', 'Prénom', 'Nom', 'Téléphone', 'Email', 'Commission', 'Rôle', 'Statut', 'Inscrit le'];
    }

    public function map($user): array
    {
        $statusLabel = ['active' => 'À jour', 'late' => 'En retard', 'suspended' => 'Suspendu'][$user->membership_status] ?? $user->membership_status;
        $roleLabel   = ['admin' => 'Admin', 'moderator' => 'Modérateur', 'member' => 'Membre'][$user->roles->first()?->name ?? 'member'];

        return [
            $user->membership_number ?? '',
            $user->first_name ?? '',
            $user->last_name ?? '',
            $user->phone,
            $user->email ?? '',
            $user->commission?->name ?? '',
            $roleLabel,
            $statusLabel,
            $user->created_at?->format('d/m/Y'),
        ];
    }
}
