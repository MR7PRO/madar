<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class Member extends Model
{
    protected $fillable = ['name', 'phone', 'email'];

    public function subscription(): Relations\HasOne
    {
        return $this->hasOne(Subscription::class);
    }
}
