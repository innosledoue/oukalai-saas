<?php

namespace App\Models;

use App\Support\PhoneNormalizer;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'association_id',
        'name', 'first_name', 'last_name',
        'email', 'phone', 'password',
        'avatar_path',
        'membership_number', 'commission_id', 'membership_status',
        'is_active', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $appends = ['avatar_url'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ── Relations ────────────────────────────────────────────────
    public function association(): BelongsTo
    {
        return $this->belongsTo(Association::class);
    }

    public function commission(): BelongsTo
    {
        return $this->belongsTo(Commission::class);
    }

    // ── Mutators ─────────────────────────────────────────────────
    /** Normalise systématiquement le numéro de téléphone au format E.164 +225XXXXXXXXXX */
    public function setPhoneAttribute(?string $value): void
    {
        $this->attributes['phone'] = PhoneNormalizer::normalize($value);
    }

    // ── Accessors ────────────────────────────────────────────────
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return Storage::disk('public')->url($this->avatar_path);
        }

        $name = urlencode($this->name ?? 'Membre');
        return "https://ui-avatars.com/api/?name={$name}&background=F97316&color=fff&size=128";
    }

    public function getFullNameAttribute(): string
    {
        if ($this->first_name || $this->last_name) {
            return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
        }
        return $this->name ?? '';
    }

    // ── Rôles helpers (via Spatie) ───────────────────────────────
    public function isSuperAdmin(): bool { return $this->hasRole('super_admin'); }
    public function isAdmin(): bool      { return $this->hasRole('admin'); }
    public function isModerator(): bool  { return $this->hasRole('moderator'); }
    public function isMember(): bool     { return $this->hasRole('member'); }

    /** Tout rôle interne à une association (≠ super_admin). */
    public function belongsToAssociation(): bool
    {
        return $this->association_id !== null;
    }

    /** Helpers statut adhésion */
    public function isActiveMember(): bool { return $this->membership_status === 'active'; }
    public function isLateMember(): bool   { return $this->membership_status === 'late'; }
    public function isSuspendedMember(): bool { return $this->membership_status === 'suspended'; }
}
