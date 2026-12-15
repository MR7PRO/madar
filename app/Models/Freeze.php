<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class Freeze extends Model
{
    protected $fillable = ['starts_on', 'until', 'resumed_on', 'user_id'];

    protected $casts = ['starts_on' => 'immutable_date:Y-m-d', 'until' => 'immutable_date:Y-m-d', 'resumed_on' => 'immutable_date:Y-m-d'];

    public function subscription(): Relations\BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function user(): Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
