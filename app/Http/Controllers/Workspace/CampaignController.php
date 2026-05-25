<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\StoreCampaignRequest;
use App\Http\Requests\Workspace\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Models\Commission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CampaignController extends Controller
{
    public function index(Request $request): Response
    {
        $campaigns = Campaign::query()
            ->with('commission:id,name,color')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('start_date')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Workspace/Campaigns/Index', [
            'campaigns' => $campaigns,
            'filters'   => ['status' => $request->string('status')->toString()],
        ]);
    }

    public function create(Request $request): Response
    {
        $commissions = Commission::where('association_id', $request->user()->association_id)
            ->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Workspace/Campaigns/Create', [
            'commissions'    => $commissions,
            'defaultAmount'  => optional($request->user()->association)->default_contribution_amount,
            'defaultFrequency' => optional($request->user()->association)->default_frequency,
        ]);
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['status']     = $data['status'] ?? 'draft';

        Campaign::create($data);

        return redirect()->route('workspace.campaigns.index')->with('success', 'Campagne créée.');
    }

    public function show(Campaign $campaign): Response
    {
        $campaign->load('commission:id,name,color', 'creator:id,name');

        return Inertia::render('Workspace/Campaigns/Show', [
            'campaign'             => $campaign,
            'computedTargetAmount' => $campaign->computedTargetAmount(),
        ]);
    }

    public function edit(Request $request, Campaign $campaign): Response
    {
        $commissions = Commission::where('association_id', $request->user()->association_id)
            ->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Workspace/Campaigns/Edit', [
            'campaign'    => $campaign,
            'commissions' => $commissions,
        ]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $campaign->update($request->validated());
        return back()->with('success', 'Campagne mise à jour.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $campaign->delete();
        return redirect()->route('workspace.campaigns.index')->with('success', 'Campagne archivée.');
    }

    /** Bascule rapide draft ↔ active. */
    public function toggleStatus(Request $request, Campaign $campaign): RedirectResponse
    {
        $next = match ($campaign->status) {
            'draft'  => 'active',
            'active' => 'closed',
            'closed' => 'archived',
            default  => $campaign->status,
        };
        $campaign->update(['status' => $next]);
        return back()->with('success', "Statut mis à jour : {$campaign->statusLabel()}");
    }
}
