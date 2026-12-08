<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FarmerGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'leader_name',
        'leader_phone',
        'notes',
    ];

    public function farmers(): HasMany
    {
        return $this->hasMany(Farmer::class);
    }
}
