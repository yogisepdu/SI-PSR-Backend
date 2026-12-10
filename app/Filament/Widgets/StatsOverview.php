<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\ActivityBudget;
use App\Models\ActivityStage;
use App\Models\Farmer;
use App\Models\FarmerGroup;
use App\Models\Land;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    /**
     * Dashboard ini hanya untuk Super Admin dan Admin.
     */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Format angka Indonesia.
     */
    private function formatNumber(
        int|float|string $number,
        int $decimals = 0
    ): string {
        return number_format(
            (float) $number,
            $decimals,
            ',',
            '.'
        );
    }

    protected function getStats(): array
    {
        // =========================================
        // KELOMPOK TANI
        // =========================================

        $totalFarmerGroups = FarmerGroup::query()->count();

        // =========================================
        // PETANI
        // =========================================

        $totalFarmers = Farmer::query()->count();

        $farmersWithLand = Farmer::query()
            ->whereHas('lands')
            ->count();

        $farmersWithoutLand = max(
            0,
            $totalFarmers - $farmersWithLand
        );

        // =========================================
        // LAHAN
        // =========================================

        $totalLands = Land::query()->count();

        $totalLandArea = Land::query()
            ->sum('area');

        $averageLandArea = $totalLands > 0
            ? $totalLandArea / $totalLands
            : 0;

        // =========================================
        // TAHAPAN KEGIATAN
        // =========================================

        $totalActivityStages = ActivityStage::query()
            ->where('is_active', true)
            ->count();

        // =========================================
        // JENIS KEGIATAN
        // =========================================

        $totalActivities = Activity::query()
            ->where('is_active', true)
            ->count();

        // =========================================
        // PAKET ANGGARAN
        // =========================================

        $totalActivityBudgets = ActivityBudget::query()
            ->count();

        return [

            Stat::make(
                'Total Kelompok Tani',
                $this->formatNumber($totalFarmerGroups)
            )
                ->description('Seluruh kelompok tani terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make(
                'Total Petani',
                $this->formatNumber($totalFarmers)
            )
                ->description('Seluruh petani terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make(
                'Total Bidang Lahan',
                $this->formatNumber($totalLands)
            )
                ->description('Seluruh bidang lahan terdaftar')
                ->descriptionIcon('heroicon-m-map')
                ->color('warning'),

            Stat::make(
                'Total Luas Lahan',
                $this->formatNumber($totalLandArea, 2) . ' Ha'
            )
                ->description(
                    'Rata-rata ' .
                        $this->formatNumber($averageLandArea, 2) .
                        ' Ha per bidang'
                )
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('success'),

            Stat::make(
                'Tahapan Kegiatan',
                $this->formatNumber($totalActivityStages)
            )
                ->description('Tahapan program yang aktif')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),

            Stat::make(
                'Jenis Kegiatan',
                $this->formatNumber($totalActivities)
            )
                ->description('Master kegiatan yang aktif')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info'),

            Stat::make(
                'Paket Anggaran',
                $this->formatNumber($totalActivityBudgets)
            )
                ->description('Paket anggaran per kelompok dan tahapan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make(
                'Petani Belum Memiliki Lahan',
                $this->formatNumber($farmersWithoutLand)
            )
                ->description('Petani tanpa bidang lahan aktif')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color(
                    $farmersWithoutLand > 0
                        ? 'danger'
                        : 'success'
                ),

        ];
    }
}
