<?php

namespace App\Filament\Widgets;

use App\Models\FarmerGroup;
use Filament\Widgets\ChartWidget;

class LandAreaByGroupChart extends ChartWidget
{
    protected ?string $heading = 'Luas Lahan per Kelompok Tani';

    protected ?string $description =
    'Delapan kelompok tani dengan total luas lahan terbesar.';

    protected static ?int $sort = 4;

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
        $groups = FarmerGroup::query()
            ->leftJoin('farmers', 'farmers.farmer_group_id', '=', 'farmer_groups.id')
            ->leftJoin('lands', 'lands.farmer_id', '=', 'farmers.id')
            ->select('farmer_groups.id', 'farmer_groups.name')
            ->selectRaw('COALESCE(SUM(lands.area), 0) as total_area')
            ->groupBy('farmer_groups.id', 'farmer_groups.name')
            ->orderByDesc('total_area')
            ->limit(8)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Luas Lahan (Ha)',
                    'data' => $groups
                        ->map(
                            fn($group): float =>
                            round((float) $group->total_area, 2)
                        )
                        ->all(),
                    'backgroundColor' => '#D6A84B',
                    'borderRadius' => 6,
                    'maxBarThickness' => 35,
                ],
            ],
            'labels' => $groups
                ->map(fn($group): string => $group->name)
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}
