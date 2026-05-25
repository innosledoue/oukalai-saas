<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Association extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'type',
        'region', 'city', 'country',
        'logo_path', 'primary_color', 'secondary_color',
        'phone', 'email',
        'subscription_plan', 'currency', 'timezone',
        'default_contribution_amount', 'default_frequency',
        'is_active', 'suspended_at', 'suspension_reason',
    ];

    protected $casts = [
        'default_contribution_amount' => 'decimal:2',
        'is_active'                   => 'boolean',
        'suspended_at'                => 'datetime',
    ];

    protected $appends = ['logo_url'];

    // ── Lifecycle : génération auto du slug ──────────────────────
    protected static function booted(): void
    {
        static::creating(function (Association $a) {
            if (empty($a->slug)) {
                $a->slug = static::generateUniqueSlug($a->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base ?: 'asso';
        $i    = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . ++$i;
        }
        return $slug;
    }

    // ── Relations ────────────────────────────────────────────────
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->whereHas('roles', fn ($q) => $q->where('name', 'admin'));
    }

    public function members(): HasMany
    {
        return $this->hasMany(User::class)->whereHas('roles', fn ($q) => $q->where('name', 'member'));
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    // ── Accessors ────────────────────────────────────────────────
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null;
    }

    // ── Helpers ──────────────────────────────────────────────────
    public function isSuspended(): bool
    {
        return ! $this->is_active || $this->suspended_at !== null;
    }
}
