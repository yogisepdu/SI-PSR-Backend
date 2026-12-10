<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'farmer_group_id',
        'name',
        'address',
        'nik',
        'family_card_number',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Farmer $farmer) {
            // Hapus seluruh data lahan milik petani
            $farmer->lands()->each(function (Land $land) {
                $land->delete();
            });
        });

        static::restoring(function (Farmer $farmer) {
            // Pulihkan kembali data lahan ketika petani dipulihkan
            $farmer->lands()->withTrashed()->each(function (Land $land) {
                $land->restore();
            });
        });
    }

    public function farmerGroup(): BelongsTo
    {
        return $this->belongsTo(FarmerGroup::class);
    }

    public function lands(): HasMany
    {
        return $this->hasMany(Land::class);
    }


    /**
     * Daftar penugasan untuk petani ini.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }
}
