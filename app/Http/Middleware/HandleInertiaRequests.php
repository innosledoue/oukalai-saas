<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     */
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Props partagées à toutes les pages Inertia.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),

            'auth' => [
                'user' => $user ? [
                    'id'               => $user->id,
                    'name'             => $user->name,
                    'email'            => $user->email,
                    'phone'            => $user->phone,
                    'avatar_path'      => $user->avatar_path,
                    'is_active'        => $user->is_active,
                    'establishment_id' => $user->establishment_id,
                    'roles'            => $user->getRoleNames(),     // collection -> JSON array
                    'establishment'    => $user->establishment?->only([
                        'id', 'name', 'slug', 'type', 'city',
                        'currency', 'timezone', 'vat_rate', 'service_rate',
                        'logo_path', 'is_active',
                    ]),
                ] : null,
            ],

            // Messages flash (notifications après redirect)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
                'info'    => fn () => $request->session()->get('info'),
            ],

            // Constantes côté front (pratique pour formulaires)
            'app' => [
                'name'     => config('app.name'),
                'locale'   => app()->getLocale(),
                'currency' => 'XOF',
            ],
        ];
    }
}
