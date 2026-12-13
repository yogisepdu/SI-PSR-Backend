<?php

namespace App\Filament\Widgets;

use App\Models\ActivityBudget;
use App\Services\ActivityBudgetService;
use Filament\Widgets\ChartWidget;

class ActivityStageProgressChart extends ChartWidget
{
    protected ?string $heading = 'Progres Realisasi per Tahapan';

    protected ?string $description =
    'Persentase nilai kegiatan yang telah disetujui dibandingkan anggaran awal.';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasAnyRole(['super_admin', 'admin']);
    }

    protected function getData(): array
    {
        $budgets = ActivityBudget::query()
            ->with('activityStage')
            ->orderBy('activity_stage_id')
            ->get();

        $stageTotals = [];

        $service = app(ActivityBudgetService::class);

        foreach ($budgets as $budget) {
            $stage = $budget->activityStage;

            if (! $stage) {
                continue;
            }

            $key = (int) $budget->activity_stage_id;

            if (! isset($stageTotals[$key])) {
                $stageTotals[$key] = [
                    'label' => $stage->code . ' - ' . $stage->name,
                    'initial' => 0,
                    'approved' => 0,
                ];
            }

            $summary = $service->getBudgetSummary(
                (int) $budget->farmer_group_id,
                (int) $budget->activity_stage_id
            );

            $stageTotals[$key]['initial'] +=
                (float) $summary->sum('initial_amount');

            $stageTotals[$key]['approved'] +=
                (float) $summary->sum('approved_amount');
        }

        $labels = [];
        $progressValues = [];

        foreach ($stageTotals as $totals) {
            $labels[] = $totals['label'];

            $progressValues[] = $totals['initial'] > 0
                ? round(
                    min(
                        100,
                        ($totals['approved'] / $totals['initial']) * 100
                    ),
                    2
                )
                : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Progres Realisasi (%)',
                    'data' => $progressValues,
                    'backgroundColor' => '#28734B',
                    'borderRadius' => 6,
                    'maxBarThickness' => 38,
                ],
            ],
            'labels' => $labels,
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
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'max' => 100,
                    'ticks' => [
                        'callback' => 'function(value) { return value + "%"; }',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}
