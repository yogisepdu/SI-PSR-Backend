<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\ActivityBudget;
use App\Models\ActivityBudgetItem;
use App\Models\ActivityReport;
use App\Models\ActivityStage;
use App\Models\Farmer;
use App\Models\FarmerGroup;
use App\Models\Land;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasAnyRole(['super_admin', 'admin']);
    }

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
        // Data kelompok tani
        $totalFarmerGroups = FarmerGroup::query()->count();

        // Data petani
        $totalFarmers = Farmer::query()->count();

        $farmersWithLand = Farmer::query()
            ->whereHas('lands')
            ->count();

        $farmersWithoutLand = max(
            0,
            $totalFarmers - $farmersWithLand
        );

        // Data lahan
        $totalLands = Land::query()->count();

        $totalLandArea = (float) Land::query()->sum('area');

        // Data petugas
        $totalOfficers = User::query()
            ->whereHas(
                'roles',
                fn($query) => $query->where('name', 'petugas')
            )
            ->count();

        // Penugasan aktif
        $activeAssignments = \App\Models\Assignment::query()
            ->where('is_active', true)
            ->count();

        // Tahapan dan kegiatan aktif
        $totalActivityStages = ActivityStage::query()
            ->where('is_active', true)
            ->count();

        $totalActivities = Activity::query()
            ->where('is_active', true)
            ->count();

        // Anggaran
        $totalActivityBudgets = ActivityBudget::query()->count();

        $totalBudgetAmount = (float) ActivityBudgetItem::query()
            ->sum('amount');

        // Laporan
        $totalReports = ActivityReport::query()->count();

        $submittedReports = ActivityReport::query()
            ->where('status', 'submitted')
            ->count();

        $approvedReports = ActivityReport::query()
            ->where('status', 'approved')
            ->count();

        $rejectedReports = ActivityReport::query()
            ->where('status', 'rejected')
            ->count();

        return [
            Stat::make(
                'Kelompok Tani',
                $this->formatNumber($totalFarmerGroups)
            )
                ->description('Kelompok tani terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make(
                'Total Petani',
                $this->formatNumber($totalFarmers)
            )
                ->description(
                    $this->formatNumber($farmersWithLand)
                        . ' memiliki lahan · '
                        . $this->formatNumber($farmersWithoutLand)
                        . ' belum memiliki lahan'
                )
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make(
                'Bidang Lahan',
                $this->formatNumber($totalLands)
            )
                ->description(
                    'Total luas '
                        . $this->formatNumber($totalLandArea, 2)
                        . ' Ha'
                )
                ->descriptionIcon('heroicon-m-map')
                ->color('warning'),

            Stat::make(
                'Petugas Lapangan',
                $this->formatNumber($totalOfficers)
            )
                ->description(
                    $this->formatNumber($activeAssignments)
                        . ' penugasan aktif'
                )
                ->descriptionIcon('heroicon-m-user-circle')
                ->color('primary'),

            Stat::make(
                'Tahapan Kegiatan',
                $this->formatNumber($totalActivityStages)
            )
                ->description('Tahapan program yang aktif')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('info'),

            Stat::make(
                'Jenis Kegiatan',
                $this->formatNumber($totalActivities)
            )
                ->description('Master kegiatan yang aktif')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('success'),

            Stat::make(
                'Paket Anggaran',
                $this->formatNumber($totalActivityBudgets)
            )
                ->description(
                    'Total Rp '
                        . $this->formatNumber($totalBudgetAmount)
                )
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make(
                'Total Laporan',
                $this->formatNumber($totalReports)
            )
                ->description('Seluruh laporan kegiatan')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make(
                'Menunggu Pemeriksaan',
                $this->formatNumber($submittedReports)
            )
                ->description('Laporan yang perlu diperiksa')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make(
                'Laporan Disetujui',
                $this->formatNumber($approvedReports)
            )
                ->description('Laporan menjadi realisasi resmi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(
                'Laporan Ditolak',
                $this->formatNumber($rejectedReports)
            )
                ->description('Laporan perlu diperbaiki')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
        ];
    }
}
