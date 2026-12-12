<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Land extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'farmer_id',
        'field_number',
        'address',
        'area',
        'document_number',
        'shm_number',
        'description',
        'x',
        'y',
        'x_1',
        'y_1',
    ];

    protected function casts(): array
    {
        return [
            'area' => 'decimal:2',
            'x' => 'decimal:8',
            'y' => 'decimal:8',
            'x_1' => 'decimal:8',
            'y_1' => 'decimal:8',
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function coordinates(): HasMany
    {
        return $this->hasMany(LandCoordinate::class)
            ->orderBy('sort_order');
    }

    public function activityReports(): HasMany
    {
        return $this->hasMany(ActivityReport::class);
    }
}
