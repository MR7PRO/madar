<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class Plan extends Model
{
    protected $fillable = ['name', 'days', 'fee'];

    public function subscriptions(): Relations\HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
