<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandCoordinate extends Model
{
    protected $fillable = [
        'land_id',
        'sort_order',
        'x',
        'y',
        'x_1',
        'y_1',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'x' => 'decimal:9',
            'y' => 'decimal:9',
            'x_1' => 'decimal:9',
            'y_1' => 'decimal:9',
        ];
    }

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }
}
