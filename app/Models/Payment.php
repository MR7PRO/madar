<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class Payment extends Model
{
    protected $fillable = ['payer_name', 'plan_name', 'cashier_name', 'user_id', 'amount', 'method', 'purpose', 'balance_after', 'coverage_until'];

    protected $casts = ['coverage_until' => 'immutable_date:Y-m-d'];

    public function cycle(): Relations\BelongsTo
    {
        return $this->belongsTo(Cycle::class);
    }

    public function user(): Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function canOfferRenewal(): bool
    {
        if ($this->purpose !== 'settle' || $this->balance_after !== 0) {
            return false;
        }

        $subscription = $this->cycle->subscription;

        return $subscription->balance === 0
            && $subscription->state() !== 'frozen'
            && ! $subscription->payments()->where('payments.id', '>', $this->id)->exists();
    }

    public const METHODS = ['cash' => 'نقدي', 'transfer' => 'تحويل بنكي'];

    public const PURPOSES = ['renew' => 'تجديد', 'settle' => 'سداد'];
}
