<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\UpdateSettingsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Workspace/Settings/Index', [
            'association' => $request->user()->association,
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $assoc = $request->user()->association;
        $data  = $request->validated();

        // Upload du logo
        if ($request->hasFile('logo')) {
            // On supprime l'ancien
            if ($assoc->logo_path) {
                Storage::disk('public')->delete($assoc->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }
        unset($data['logo']);

        $assoc->update($data);

        return back()->with('success', 'Paramètres mis à jour.');
    }

    public function removeLogo(Request $request): RedirectResponse
    {
        $assoc = $request->user()->association;
        if ($assoc->logo_path) {
            Storage::disk('public')->delete($assoc->logo_path);
            $assoc->update(['logo_path' => null]);
        }
        return back()->with('success', 'Logo supprimé.');
    }
}
