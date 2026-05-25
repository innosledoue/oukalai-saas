<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\StoreCommissionRequest;
use App\Models\Commission;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CommissionController extends Controller
{
    public function index(): Response
    {
        $commissions = Commission::query()
            ->withCount('members')
            ->orderBy('name')
            ->get();

        return Inertia::render('Workspace/Commissions/Index', [
            'commissions' => $commissions,
        ]);
    }

    public function store(StoreCommissionRequest $request): RedirectResponse
    {
        Commission::create($request->validated());
        return back()->with('success', 'Commission créée.');
    }

    public function update(StoreCommissionRequest $request, Commission $commission): RedirectResponse
    {
        $commission->update($request->validated());
        return back()->with('success', 'Commission mise à jour.');
    }

    public function destroy(Commission $commission): RedirectResponse
    {
        $commission->delete();
        return back()->with('success', 'Commission supprimée.');
    }
}
