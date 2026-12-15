<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class Cycle extends Model
{
    protected $fillable = ['starts_on', 'ends_on', 'fee'];

    protected $casts = ['starts_on' => 'immutable_date:Y-m-d', 'ends_on' => 'immutable_date:Y-m-d'];

    public function subscription(): Relations\BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function payments(): Relations\HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
