<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityBudget extends Model
{
    protected $fillable = [
        'farmer_group_id',
        'activity_stage_id',
        'area_snapshot',
        'notes',
    ];

    protected $casts = [
        'area_snapshot' => 'decimal:4',
    ];

    protected static function booted(): void
    {
        static::creating(function (ActivityBudget $budget) {
            if ($budget->area_snapshot === null) {
                $budget->area_snapshot = Land::query()
                    ->whereHas('farmer', function ($query) use ($budget) {
                        $query->where(
                            'farmer_group_id',
                            $budget->farmer_group_id
                        );
                    })
                    ->sum('area');
            }
        });
    }

    public function farmerGroup(): BelongsTo
    {
        return $this->belongsTo(FarmerGroup::class);
    }

    public function activityStage(): BelongsTo
    {
        return $this->belongsTo(ActivityStage::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ActivityBudgetItem::class);
    }
}
