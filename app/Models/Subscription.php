<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Subscription extends Model
{
    protected $fillable = ['plan_id', 'ends_on', 'balance', 'frozen_until', 'version'];

    protected $casts = ['ends_on' => 'immutable_date:Y-m-d', 'frozen_until' => 'immutable_date:Y-m-d'];

    public function member(): Relations\BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function plan(): Relations\BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function cycles(): Relations\HasMany
    {
        return $this->hasMany(Cycle::class);
    }

    public function freezes(): Relations\HasMany
    {
        return $this->hasMany(Freeze::class);
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(Payment::class, Cycle::class);
    }

    public const STATES = ['active' => 'نشط', 'frozen' => 'مجمّد', 'expired' => 'منتهي', 'none' => 'بلا اشتراك'];

    public function renewalStart(?CarbonImmutable $day = null): CarbonImmutable
    {
        $day ??= today()->toImmutable();

        return $this->ends_on->gt($day) ? $this->ends_on : $day;
    }

    public function renewalEnd(?CarbonImmutable $day = null): CarbonImmutable
    {
        return $this->renewalStart($day)->addDays($this->plan->days);
    }

    public function state(?CarbonImmutable $day = null): string
    {
        $day ??= today()->toImmutable();
        if ($this->ends_on->lte($day)) {
            return 'expired';
        }

        return $this->frozen_until?->gt($day) ? 'frozen' : 'active';
    }

    public function scopeStateIs(Builder $query, string $state, ?CarbonImmutable $day = null): void
    {
        $now = $day ?? today()->toImmutable();
        match ($state) {
            'expired' => $query->where('ends_on', '<=', $now),
            'frozen' => $query->where('ends_on', '>', $now)->where('frozen_until', '>', $now),
            'active' => $query->where('ends_on', '>', $now)->where(fn ($q) => $q->whereNull('frozen_until')->orWhere('frozen_until', '<=', $now)),
            'due' => $query->where('balance', '>', 0),
            'soon' => $query->stateIs('active', $now)->where('ends_on', '<=', $now->addDays(7)),
            default => throw new \InvalidArgumentException('Unknown state')
        };
    }
}
