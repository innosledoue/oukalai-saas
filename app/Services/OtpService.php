<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Service de génération / vérification de codes OTP par SMS.
 *
 * En dev (OTP_DRIVER=log), le code est loggé dans storage/logs/laravel.log
 * En prod, on remplacera le driver par Orange SMS API CI ou Twilio.
 */
class OtpService
{
    private int $codeLength;
    private int $expiryMinutes;
    private int $maxAttempts;
    private string $driver;

    public function __construct()
    {
        $this->codeLength    = (int) config('otp.length', 6);
        $this->expiryMinutes = (int) config('otp.expiry_minutes', 5);
        $this->maxAttempts   = (int) config('otp.max_attempts', 3);
        $this->driver        = (string) config('otp.driver', 'log');
    }

    /**
     * Génère un OTP, le persiste en DB (hashé) et l'envoie via le driver SMS.
     */
    public function generateAndSend(string $phone, string $purpose = 'login', ?string $ip = null, ?string $userAgent = null): OtpCode
    {
        // Invalider les anciens OTP non utilisés pour ce phone + purpose
        OtpCode::where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->update(['used_at' => now()]); // marqués comme "utilisés" pour les retirer du cycle

        $code = $this->randomCode();

        $otp = OtpCode::create([
            'phone'      => $phone,
            'code_hash'  => Hash::make($code),
            'purpose'    => $purpose,
            'expires_at' => now()->addMinutes($this->expiryMinutes),
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);

        $this->sendSms($phone, $code, $purpose);

        return $otp;
    }

    /**
     * Vérifie un code OTP. Retourne true si valide (et marque comme utilisé).
     */
    public function verify(string $phone, string $code, string $purpose = 'login'): bool
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->orderByDesc('id')
            ->first();

        if (! $otp) {
            return false;
        }

        if ($otp->attempts >= $this->maxAttempts) {
            $otp->markUsed();
            return false;
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');
            return false;
        }

        $otp->markUsed();
        return true;
    }

    /**
     * Envoi du SMS via le driver configuré.
     */
    protected function sendSms(string $phone, string $code, string $purpose): void
    {
        $message = match ($purpose) {
            'login'            => "OUKALAI : votre code de connexion est {$code}. Valide {$this->expiryMinutes} min. Ne le partagez avec personne.",
            'sensitive_action' => "OUKALAI : code de validation {$code}. Valide {$this->expiryMinutes} min.",
            default            => "OUKALAI : {$code}",
        };

        switch ($this->driver) {
            case 'log':
                Log::info("[OTP] SMS to {$phone}: {$message}");
                break;
            case 'orange':
                // TODO Phase 2 : intégrer Orange SMS API CI
                Log::info("[OTP-orange-todo] {$phone}: {$message}");
                break;
            case 'twilio':
                // TODO Phase 2 : intégrer Twilio SDK
                Log::info("[OTP-twilio-todo] {$phone}: {$message}");
                break;
            default:
                Log::warning("[OTP] Driver inconnu : {$this->driver}");
        }
    }

    protected function randomCode(): string
    {
        $max = (10 ** $this->codeLength) - 1;
        return str_pad((string) random_int(0, $max), $this->codeLength, '0', STR_PAD_LEFT);
    }
}
