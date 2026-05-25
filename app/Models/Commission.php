<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAssociation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Commission extends Model
{
    use HasFactory, BelongsToAssociation;

    protected $fillable = [
        'association_id', 'name', 'slug', 'description', 'color', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Commission $c) {
            if (empty($c->slug)) {
                $c->slug = Str::slug($c->name) ?: 'commission';
            }
        });
    }

    public function association(): BelongsTo
    {
        return $this->belongsTo(Association::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
