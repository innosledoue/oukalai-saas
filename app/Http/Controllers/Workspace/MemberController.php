<?php

namespace App\Http\Controllers\Workspace;

use App\Exports\MembersExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\StoreMemberRequest;
use App\Http\Requests\Workspace\UpdateMemberRequest;
use App\Imports\MembersImport;
use App\Models\Commission;
use App\Models\User;
use App\Services\MembershipNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MemberController extends Controller
{
    public function __construct(private readonly MembershipNumberGenerator $numbers) {}

    /** Liste paginée des membres avec filtres avancés (US-004). */
    public function index(Request $request): Response
    {
        $assoId = $request->user()->association_id;

        $members = User::query()
            ->where('association_id', $assoId)
            ->with('commission:id,name,color')
            // Restreint aux rôles tenant (exclut super_admin éventuellement présent)
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['admin', 'moderator', 'member']))
            // Filtres
            ->when($request->filled('status'), fn ($q) => $q->where('membership_status', $request->string('status')))
            ->when($request->filled('commission_id'), fn ($q) => $q->where('commission_id', $request->integer('commission_id')))
            ->when($request->filled('role'), fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('name', $request->string('role'))))
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = $request->string('q')->toString();
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%")
                       ->orWhere('phone', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%")
                       ->orWhere('membership_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        // On ajoute les rôles à chaque membre pour affichage
        $members->getCollection()->transform(function (User $m) {
            $m->setAttribute('primary_role', $m->roles->first()?->name ?? 'member');
            return $m;
        });

        $commissions = Commission::query()
            ->where('association_id', $assoId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'color']);

        // KPIs en-tête
        $kpis = [
            'total'     => User::where('association_id', $assoId)->whereHas('roles', fn ($q) => $q->whereIn('name', ['admin', 'moderator', 'member']))->count(),
            'active'    => User::where('association_id', $assoId)->where('membership_status', 'active')->count(),
            'late'      => User::where('association_id', $assoId)->where('membership_status', 'late')->count(),
            'suspended' => User::where('association_id', $assoId)->where('membership_status', 'suspended')->count(),
        ];

        return Inertia::render('Workspace/Members/Index', [
            'members'     => $members,
            'commissions' => $commissions,
            'filters'     => [
                'q'             => $request->string('q')->toString(),
                'status'        => $request->string('status')->toString(),
                'commission_id' => $request->integer('commission_id') ?: null,
                'role'          => $request->string('role')->toString(),
            ],
            'kpis'        => $kpis,
        ]);
    }

    public function create(Request $request): Response
    {
        $commissions = Commission::where('association_id', $request->user()->association_id)
            ->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Workspace/Members/Create', [
            'commissions' => $commissions,
        ]);
    }

    /** Création manuelle d'un membre (US-005). */
    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $association = $request->user()->association;

        DB::transaction(function () use ($data, $association) {
            $member = User::create([
                'association_id'    => $association->id,
                'name'              => trim($data['first_name'] . ' ' . $data['last_name']),
                'first_name'        => $data['first_name'],
                'last_name'         => $data['last_name'],
                'phone'             => $data['phone'],
                'email'             => $data['email'] ?? null,
                'password'          => Hash::make(Str::random(32)), // Pas utilisé par le membre (login OTP)
                'commission_id'     => $data['commission_id'] ?? null,
                'membership_status' => $data['membership_status'] ?? 'active',
                'is_active'         => true,
                'email_verified_at' => now(),
                'membership_number' => $this->numbers->nextFor($association),
            ]);

            $member->syncRoles([$data['role'] ?? 'member']);
        });

        return redirect()->route('workspace.members.index')->with('success', 'Membre ajouté.');
    }

    public function edit(Request $request, User $member): Response
    {
        $this->authorizeSameTenant($request, $member);

        $member->load('commission:id,name,color', 'roles:id,name');

        $commissions = Commission::where('association_id', $request->user()->association_id)
            ->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Workspace/Members/Edit', [
            'member'      => $member,
            'commissions' => $commissions,
        ]);
    }

    public function update(UpdateMemberRequest $request, User $member): RedirectResponse
    {
        $this->authorizeSameTenant($request, $member);

        $data = $request->validated();
        if (isset($data['first_name']) || isset($data['last_name'])) {
            $data['name'] = trim(($data['first_name'] ?? $member->first_name) . ' ' . ($data['last_name'] ?? $member->last_name));
        }

        $member->update($data);

        return back()->with('success', 'Membre mis à jour.');
    }

    public function destroy(Request $request, User $member): RedirectResponse
    {
        $this->authorizeSameTenant($request, $member);

        $member->update(['is_active' => false, 'membership_status' => 'suspended']);
        $member->delete();

        return redirect()->route('workspace.members.index')->with('success', 'Membre supprimé.');
    }

    /** Sécurité : empêche la fuite cross-tenant si l'URL est manipulée. */
    protected function authorizeSameTenant(Request $request, User $member): void
    {
        if ($member->association_id !== $request->user()->association_id) {
            abort(404);
        }
    }

    /** Affiche l'écran d'import (upload + lien template). */
    public function importForm(): Response
    {
        return Inertia::render('Workspace/Members/Import');
    }

    /** Télécharge un template CSV minimaliste (sans dépendance). */
    public function downloadTemplate(): \Symfony\Component\HttpFoundation\Response
    {
        $headers = ['prenom','nom','telephone','email','commission','statut','role'];
        $sample  = [
            ['Adjoua','Konan','0707070707','adjoua@example.ci','Bureau Jeunesse','active','member'],
            ['Moussa','Diallo','0508080808','','Trésorerie','active','moderator'],
            ['Fatou','Yéo','0102030405','','','late','member'],
        ];

        $csv = implode(',', $headers) . "\n";
        foreach ($sample as $row) {
            $csv .= implode(',', array_map(fn ($v) => '"' . str_replace('"', '""', $v) . '"', $row)) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="oukalai-template-membres.csv"',
        ]);
    }

    /** Traite l'import du fichier. */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ]);

        $importer = new MembersImport(
            association: $request->user()->association,
            numbers:     app(MembershipNumberGenerator::class),
        );

        Excel::import($importer, $request->file('file'));

        $msg = "{$importer->report['created']} membre(s) importé(s), {$importer->report['skipped']} doublon(s) ignoré(s)";
        if (count($importer->report['errors']) > 0) {
            $msg .= ", " . count($importer->report['errors']) . " erreur(s).";
        }

        return redirect()
            ->route('workspace.members.index')
            ->with('success', $msg)
            ->with('import_errors', $importer->report['errors']);
    }

    /** Export Excel de la liste filtrée. */
    public function export(Request $request): BinaryFileResponse
    {
        $filters = [
            'q'             => $request->string('q')->toString() ?: null,
            'status'        => $request->string('status')->toString() ?: null,
            'commission_id' => $request->integer('commission_id') ?: null,
            'role'          => $request->string('role')->toString() ?: null,
        ];

        $filename = 'oukalai-membres-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(
            new MembersExport($request->user()->association_id, array_filter($filters)),
            $filename
        );
    }
}
