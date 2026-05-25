<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAssociation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use HasFactory, BelongsToAssociation, SoftDeletes;

    protected $fillable = [
        'association_id', 'name', 'description',
        'amount_per_member', 'target_amount',
        'audience', 'commission_id',
        'start_date', 'end_date',
        'status', 'reminders_enabled',
        'created_by',
    ];

    protected $casts = [
        'amount_per_member' => 'decimal:2',
        'target_amount'     => 'decimal:2',
        'start_date'        => 'date',
        'end_date'          => 'date',
        'reminders_enabled' => 'boolean',
    ];

    // ── Relations ────────────────────────────────────────────────
    public function association(): BelongsTo
    {
        return $this->belongsTo(Association::class);
    }

    public function commission(): BelongsTo
    {
        return $this->belongsTo(Commission::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Phase 2 : public function payments(): HasMany {...}

    // ── Helpers ──────────────────────────────────────────────────
    public function isOpen(): bool
    {
        return $this->status === 'active'
            && $this->start_date <= now()->toDateString()
            && ($this->end_date === null || $this->end_date >= now()->toDateString());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft'    => 'Brouillon',
            'active'   => 'Active',
            'closed'   => 'Clôturée',
            'archived' => 'Archivée',
            default    => $this->status,
        };
    }

    /**
     * Calcule la cible (target_amount) si non renseignée :
     * nb membres concernés × amount_per_member.
     */
    public function computedTargetAmount(): float
    {
        if ($this->target_amount) {
            return (float) $this->target_amount;
        }

        $count = $this->audience === 'commission' && $this->commission_id
            ? User::where('association_id', $this->association_id)
                  ->where('commission_id', $this->commission_id)
                  ->count()
            : User::where('association_id', $this->association_id)
                  ->whereHas('roles', fn ($q) => $q->whereIn('name', ['member', 'moderator']))
                  ->count();

        return $count * (float) $this->amount_per_member;
    }
}
