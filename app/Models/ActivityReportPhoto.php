<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityReportPhoto extends Model
{
    protected $fillable = [
        'activity_report_item_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'caption',
        'taken_at',
        'latitude',
        'longitude',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'file_size' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function activityReportItem(): BelongsTo
    {
        return $this->belongsTo(ActivityReportItem::class);
    }
}
