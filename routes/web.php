<?php

use App\Http\Controllers\Admin\AssociationController;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\Member\OtpAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Workspace\CampaignController;
use App\Http\Controllers\Workspace\CommissionController;
use App\Http\Controllers\Workspace\DashboardController as WorkspaceDashboard;
use App\Http\Controllers\Workspace\MemberController;
use App\Http\Controllers\Workspace\SettingsController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,
    ]);
})->name('home');

/*
|--------------------------------------------------------------------------
| Routeur intelligent post-login (bureau)
|--------------------------------------------------------------------------
| Envoie chaque user vers le bon espace. Compatible avec Breeze.
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (! $user) return redirect()->route('login');

    if ($user->isSuperAdmin()) return redirect()->route('admin.associations.index');
    if ($user->association_id) return redirect()->route('workspace.dashboard');

    abort(403, "Votre compte n'est rattaché à aucune association.");
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profil utilisateur (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Espace SUPER ADMIN OUKALAI (back-office SaaS)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('associations', AssociationController::class);
    });

/*
|--------------------------------------------------------------------------
| Espace BUREAU ASSOCIATION (admin / moderator d'une asso)
|--------------------------------------------------------------------------
| Tenant : multi-association_id, sécurisé par middleware 'association'.
*/
Route::middleware(['auth', 'verified', 'association'])
    ->prefix('workspace')
    ->name('workspace.')
    ->group(function () {
        Route::get('/', WorkspaceDashboard::class)->name('dashboard');

        // ── Phase 1 : Membres + Commissions + Campagnes ──
        // Import / Export AVANT le resource (sinon /members/import est attrapé par /members/{member})
        Route::get('members/import',        [MemberController::class, 'importForm'])->name('members.import.form');
        Route::post('members/import',       [MemberController::class, 'import'])->name('members.import');
        Route::get('members/import/template', [MemberController::class, 'downloadTemplate'])->name('members.import.template');
        Route::get('members/export',        [MemberController::class, 'export'])->name('members.export');
        Route::resource('members', MemberController::class)->except('show');

        Route::resource('commissions', CommissionController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::resource('campaigns', CampaignController::class);
        Route::patch('campaigns/{campaign}/status', [CampaignController::class, 'toggleStatus'])
            ->name('campaigns.toggle-status');

        // ── Phase 1.5 : Settings asso ──
        Route::get('settings',         [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings',        [SettingsController::class, 'update'])->name('settings.update');
        Route::delete('settings/logo', [SettingsController::class, 'removeLogo'])->name('settings.logo.remove');

        // Phase 2+ : Route::get('finances', [FinanceController::class, 'index'])->name('finances');
        // Phase 3+ : Route::resource('votes', VoteController::class);
    });

/*
|--------------------------------------------------------------------------
| Espace MEMBRE (PWA smartphone)
|--------------------------------------------------------------------------
| Login par OTP SMS, pas par email/password (sauf admin).
*/
Route::prefix('member')->name('member.')->group(function () {
    // Auth OTP (public)
    Route::get('login',         [OtpAuthController::class, 'showLogin'])->name('login');
    Route::post('otp/send',     [OtpAuthController::class, 'sendCode'])->middleware('throttle:10,1')->name('otp.send');
    Route::get('otp/verify',    [OtpAuthController::class, 'showVerify'])->name('otp.verify.form');
    Route::post('otp/verify',   [OtpAuthController::class, 'verifyCode'])->middleware('throttle:10,1')->name('otp.verify');

    // Espace privé membre
    Route::middleware(['auth'])->group(function () {
        Route::post('logout',   [OtpAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', MemberDashboard::class)->name('dashboard');
        // Phase 2+ : Route::get('campaigns', ...)->name('campaigns');
        // Phase 2+ : Route::post('payments/{campaign}/initiate', ...)->name('payments.initiate');
    });
});

require __DIR__.'/auth.php';
