<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityStage extends Model
{
    protected $fillable = [
        'stage_number',
        'code',
        'name',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'stage_number' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function workCategories(): HasMany
    {
        return $this->hasMany(WorkCategory::class);
    }

    public function activityBudgets(): HasMany
    {
        return $this->hasMany(ActivityBudget::class);
    }

    public function activityReports(): HasMany
    {
        return $this->hasMany(ActivityReport::class);
    }
}
