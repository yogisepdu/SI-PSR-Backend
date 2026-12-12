<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityReportItem extends Model
{
    protected $fillable = [
        'activity_report_id',
        'activity_id',
        'volume',
        'unit',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'volume' => 'decimal:4',
        ];
    }

    public function activityReport(): BelongsTo
    {
        return $this->belongsTo(ActivityReport::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ActivityReportPhoto::class)
            ->orderBy('sort_order');
    }
}
