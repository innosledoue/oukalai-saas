<?php

namespace App\Services;

use App\Models\Association;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Génère un numéro d'adhésion unique au sein d'une association.
 * Format : {PREFIXE_ASSO}-{ANNEE}-{SEQ_5_DIGITS}
 *   ex: MUDEV-KGO-2026-00042
 *
 * Le préfixe est dérivé du slug de l'association (3-5 caractères).
 */
class MembershipNumberGenerator
{
    public function nextFor(Association $association): string
    {
        $prefix = $this->prefixFromSlug($association->slug);
        $year   = now()->year;

        $lastSeq = User::where('association_id', $association->id)
            ->where('membership_number', 'like', "{$prefix}-{$year}-%")
            ->selectRaw("MAX(CAST(SUBSTRING_INDEX(membership_number, '-', -1) AS UNSIGNED)) AS max_seq")
            ->value('max_seq');

        $next = ((int) $lastSeq) + 1;

        return sprintf('%s-%d-%05d', $prefix, $year, $next);
    }

    protected function prefixFromSlug(string $slug): string
    {
        $clean = strtoupper(preg_replace('/[^a-z0-9]/i', '', $slug));
        return Str::limit($clean, 5, '');
    }
}
