<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Support\PhoneNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Authentification du membre via OTP par SMS.
 * Flow :
 *  1. GET  /member/login       → écran de saisie du téléphone
 *  2. POST /member/otp/send    → envoie le code OTP par SMS
 *  3. GET  /member/otp/verify  → écran de saisie du code
 *  4. POST /member/otp/verify  → vérifie le code, login l'utilisateur
 */
class OtpAuthController extends Controller
{
    public function __construct(private readonly OtpService $otp) {}

    public function showLogin(): Response
    {
        return Inertia::render('Member/Auth/Login');
    }

    public function sendCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $phone = $this->normalizePhone($data['phone']);

        // Rate limit : max N tentatives par phone sur fenêtre
        $key = 'otp-send:' . $phone;
        $maxPerWindow = (int) config('otp.rate_limit_per_phone', 3);
        $windowSec    = (int) config('otp.rate_limit_window_min', 15) * 60;

        if (RateLimiter::tooManyAttempts($key, $maxPerWindow)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'phone' => "Trop de demandes. Réessayez dans " . ceil($seconds / 60) . " min.",
            ]);
        }
        RateLimiter::hit($key, $windowSec);

        // Vérifie que le user existe (sinon on refuse pour ne pas spammer)
        $user = User::where('phone', $phone)->first();
        if (! $user || ! $user->is_active) {
            // Log de debug en dev : facilite le diagnostic d'un numéro mal renseigné.
            // En prod, ce log permet quand même de tracer les tentatives sans révéler au client.
            Log::warning("[OTP] Numéro non trouvé ou inactif : entré='{$data['phone']}' normalisé='{$phone}'");

            // Réponse volontairement vague côté UI (anti-énumération)
            return redirect()->route('member.otp.verify.form', ['phone' => $phone])
                ->with('info', 'Si ce numéro est enregistré, un code vous a été envoyé.');
        }

        $this->otp->generateAndSend(
            phone:     $phone,
            purpose:   'login',
            ip:        $request->ip(),
            userAgent: substr((string) $request->userAgent(), 0, 255),
        );

        return redirect()->route('member.otp.verify.form', ['phone' => $phone])
            ->with('success', 'Code envoyé par SMS. Valide 5 minutes.');
    }

    public function showVerify(Request $request): Response
    {
        return Inertia::render('Member/Auth/Verify', [
            'phone' => $request->string('phone')->toString(),
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'code'  => ['required', 'string', 'size:6'],
        ]);

        $phone = $this->normalizePhone($data['phone']);

        if (! $this->otp->verify($phone, $data['code'], 'login')) {
            throw ValidationException::withMessages([
                'code' => 'Code invalide ou expiré.',
            ]);
        }

        $user = User::where('phone', $phone)->where('is_active', true)->first();
        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => 'Compte introuvable ou désactivé.',
            ]);
        }

        Auth::login($user, remember: true);
        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();

        return redirect()->intended(route('member.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('member.login');
    }

    /** Normalise le numéro via le helper centralisé (même règles que User::setPhoneAttribute). */
    protected function normalizePhone(string $raw): string
    {
        return PhoneNormalizer::normalize($raw) ?? $raw;
    }
}
