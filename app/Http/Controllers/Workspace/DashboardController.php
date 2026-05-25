<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Tableau de bord du bureau (espace association).
 * En Phase 0 : KPIs basés sur les membres uniquement.
 * Phase 1+ : campagnes, paiements, votes.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user        = $request->user();
        $association = $user->association;

        // KPIs membres
        $totalMembers   = User::where('association_id', $association->id)
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['member', 'moderator']))
            ->count();

        $activeMembers  = User::where('association_id', $association->id)
            ->where('membership_status', 'active')
            ->count();

        $lateMembers    = User::where('association_id', $association->id)
            ->where('membership_status', 'late')
            ->count();

        $suspendedMembers = User::where('association_id', $association->id)
            ->where('membership_status', 'suspended')
            ->count();

        return Inertia::render('Workspace/Dashboard', [
            'association' => [
                'id'            => $association->id,
                'name'          => $association->name,
                'type'          => $association->type,
                'logo_url'      => $association->logo_url,
                'primary_color' => $association->primary_color,
            ],
            'kpis' => [
                'total_members'     => $totalMembers,
                'active_members'    => $activeMembers,
                'late_members'      => $lateMembers,
                'suspended_members' => $suspendedMembers,
                // Placeholders Phase 1+
                'total_collected'   => 0,
                'open_campaigns'    => 0,
                'open_votes'        => 0,
            ],
        ]);
    }
}
