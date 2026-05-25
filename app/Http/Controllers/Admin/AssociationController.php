<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAssociationRequest;
use App\Http\Requests\Admin\UpdateAssociationRequest;
use App\Models\Association;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class AssociationController extends Controller
{
    /** Liste paginée des associations (avec recherche). */
    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();

        $associations = Association::query()
            ->withCount(['users', 'admins', 'members'])
            ->when($search, fn ($q) => $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', "%{$search}%")
                   ->orWhere('slug', 'like', "%{$search}%")
                   ->orWhere('region', 'like', "%{$search}%")
                   ->orWhere('city', 'like', "%{$search}%");
            }))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Associations/Index', [
            'associations' => $associations,
            'filters'      => ['q' => $search],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Associations/Create');
    }

    /** Crée une association + son premier admin (président/trésorier) en transaction. */
    public function store(StoreAssociationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $assoc = Association::create([
                'name'              => $data['name'],
                'type'              => $data['type'],
                'region'            => $data['region']            ?? null,
                'city'              => $data['city']              ?? null,
                'country'           => 'CI',
                'phone'             => $data['phone']             ?? null,
                'email'             => $data['email']             ?? null,
                'primary_color'     => $data['primary_color']     ?? '#F97316',
                'subscription_plan' => $data['subscription_plan'] ?? 'free',
                'is_active'         => true,
            ]);

            $admin = User::create([
                'association_id'    => $assoc->id,
                'name'              => trim($data['admin_first_name'] . ' ' . $data['admin_last_name']),
                'first_name'        => $data['admin_first_name'],
                'last_name'         => $data['admin_last_name'],
                'phone'             => $data['admin_phone'],
                'email'             => $data['admin_email'] ?? null,
                'password'          => Hash::make($data['admin_password']),
                'email_verified_at' => now(),
                'is_active'         => true,
                'membership_status' => 'active',
            ]);
            $admin->syncRoles(['admin']);
        });

        return redirect()
            ->route('admin.associations.index')
            ->with('success', 'Association créée avec son administrateur.');
    }

    public function show(Association $association): Response
    {
        $association->load(['users' => fn ($q) => $q->orderBy('name')]);

        return Inertia::render('Admin/Associations/Show', [
            'association' => $association,
        ]);
    }

    public function edit(Association $association): Response
    {
        return Inertia::render('Admin/Associations/Edit', [
            'association' => $association,
        ]);
    }

    /** Met à jour l'association. Gère aussi suspension / réactivation. */
    public function update(UpdateAssociationRequest $request, Association $association): RedirectResponse
    {
        $data = $request->validated();

        if (array_key_exists('is_active', $data)) {
            $becomingActive = (bool) $data['is_active'];
            if ($becomingActive && $association->suspended_at) {
                $data['suspended_at']      = null;
                $data['suspension_reason'] = null;
            } elseif (! $becomingActive && ! $association->suspended_at) {
                $data['suspended_at'] = now();
            }
        }

        $association->update($data);

        return back()->with('success', 'Association mise à jour.');
    }

    /** Archive l'association (soft delete + suspension). */
    public function destroy(Association $association): RedirectResponse
    {
        $association->update([
            'is_active'         => false,
            'suspended_at'      => now(),
            'suspension_reason' => 'Archivée par super-admin OUKALAI.',
        ]);
        $association->delete();

        return redirect()
            ->route('admin.associations.index')
            ->with('success', 'Association archivée.');
    }
}
