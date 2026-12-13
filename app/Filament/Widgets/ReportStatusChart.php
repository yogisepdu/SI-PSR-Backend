<?php

namespace App\Filament\Widgets;

use App\Models\ActivityReport;
use Filament\Widgets\ChartWidget;

class ReportStatusChart extends ChartWidget
{
    protected ?string $heading = 'Status Laporan Kegiatan';

    protected ?string $description =
    'Komposisi laporan berdasarkan status pemeriksaan.';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasAnyRole(['super_admin', 'admin']);
    }

    protected function getData(): array
    {
        $statuses = [
            'draft' => 'Draft',
            'submitted' => 'Menunggu Pemeriksaan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        $counts = ActivityReport::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => array_values($statuses),

            'datasets' => [
                [
                    'label' => 'Jumlah Laporan',
                    'data' => array_map(
                        fn(string $status): int =>
                        (int) ($counts[$status] ?? 0),
                        array_keys($statuses)
                    ),
                    'backgroundColor' => [
                        '#94A3B8',
                        '#F59E0B',
                        '#16A34A',
                        '#DC2626',
                    ],
                    'borderWidth' => 0,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '65%',
            'maintainAspectRatio' => false,
        ];
    }
}
