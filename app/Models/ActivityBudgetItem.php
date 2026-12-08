<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityBudgetItem extends Model
{
    protected $fillable = [
        'activity_budget_id',
        'activity_id',
        'norm',
        'volume',
        'unit',
        'unit_price',
        'amount',
    ];

    protected $casts = [
        'volume' => 'decimal:4',
        'unit_price' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (ActivityBudgetItem $item) {
            $item->amount = round(
                (float) $item->volume * (float) $item->unit_price,
                2
            );
        });
    }

    public function activityBudget(): BelongsTo
    {
        return $this->belongsTo(ActivityBudget::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
