<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Tableau de bord membre (PWA).
 * En Phase 0 : carte digitale + statut. Phase 2+ : campagnes/paiements/votes.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $association = $user->association;

        // Payload encodé dans le QR : permet à un admin de scanner et vérifier l'appartenance
        // Format : OUKALAI:{asso_slug}:{membership_number}:{phone_last_4}
        $qrPayload = sprintf(
            'OUKALAI:%s:%s:%s',
            $association?->slug ?? 'na',
            $user->membership_number ?? 'na',
            substr($user->phone ?? '', -4)
        );

        return Inertia::render('Member/Dashboard', [
            'member' => [
                'id'                => $user->id,
                'name'              => $user->full_name,
                'phone'             => $user->phone,
                'membership_number' => $user->membership_number,
                'membership_status' => $user->membership_status,
                'avatar_url'        => $user->avatar_url,
            ],
            'association' => $association ? [
                'id'            => $association->id,
                'name'          => $association->name,
                'logo_url'      => $association->logo_url,
                'primary_color' => $association->primary_color,
            ] : null,
            'qrPayload' => $qrPayload,
        ]);
    }
}
