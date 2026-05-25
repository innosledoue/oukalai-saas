<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protège les routes du workspace tenant (espace associatif) :
 *   - super_admin OUKALAI : redirigé vers son espace admin SaaS
 *   - users sans association rattachée : 403
 *   - users dont l'association est suspendue : 403
 */
class EnsureHasAssociation
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Super-admin OUKALAI : pas de tenant → renvoyé vers son back-office
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.associations.index');
        }

        if (! $user->association_id || ! $user->association) {
            abort(403, "Votre compte n'est rattaché à aucune association. Contactez votre bureau.");
        }

        if ($user->association->isSuspended()) {
            abort(403, "L'association « " . $user->association->name . " » est suspendue.");
        }

        return $next($request);
    }
}
