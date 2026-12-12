<?php

namespace App\Filament\Pages;

use App\Models\ActivityBudget;
use App\Services\ActivityBudgetService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use UnitEnum;

class MonitoringProgress extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Monitoring Program PSR';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Monitoring Progres';

    protected static ?string $title = 'Monitoring Progres Kegiatan';

    protected static ?string $slug = 'monitoring-progress';

    protected string $view = 'filament.pages.monitoring-progress';

    /**
     * Hanya Admin dan Super Admin yang dapat mengakses halaman ini.
     */
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null
            && (
                $user->hasRole('super_admin')
                || $user->hasRole('admin')
            );
    }

    /**
     * Query utama data anggaran.
     */
    protected function getTableQuery(): Builder|Relation|null
    {
        return ActivityBudget::query()
            ->with([
                'farmerGroup',
                'activityStage',
            ])
            ->withCount('items')
            ->withSum('items', 'amount');
    }

    /**
     * Konfigurasi tabel monitoring.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->wrap(),

                TextColumn::make('activityStage.code')
                    ->label('Tahapan')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('activityStage.name')
                    ->label('Nama Tahapan')
                    ->wrap(),

                TextColumn::make('area_snapshot')
                    ->label('Luas Areal')
                    ->formatStateUsing(
                        fn($state): string =>
                        rtrim(
                            rtrim(
                                number_format((float) $state, 4, ',', '.'),
                                '0'
                            ),
                            ','
                        ) . ' Ha'
                    )
                    ->alignEnd(),

                TextColumn::make('items_count')
                    ->label('Jumlah Kegiatan')
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),

                TextColumn::make('items_sum_amount')
                    ->label('Total Anggaran')
                    ->formatStateUsing(
                        fn($state): string =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->weight('semibold')
                    ->color('success')
                    ->alignEnd(),

                TextColumn::make('progress')
                    ->label('Progres')
                    ->state(function ($record): string {
                        $items = app(ActivityBudgetService::class)
                            ->getBudgetSummary(
                                (int) $record->farmer_group_id,
                                (int) $record->activity_stage_id
                            );

                        $initialAmount = $items->sum('initial_amount');
                        $approvedAmount = $items->sum('approved_amount');

                        $progress = $initialAmount > 0
                            ? ($approvedAmount / $initialAmount) * 100
                            : 0;

                        return number_format(
                            min(100, $progress),
                            2,
                            ',',
                            '.'
                        ) . '%';
                    })
                    ->badge()
                    ->color('success')
                    ->alignCenter(),

            ])
            ->filters([
                SelectFilter::make('farmer_group_id')
                    ->label('Kelompok Tani')
                    ->relationship('farmerGroup', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('activity_stage_id')
                    ->label('Tahapan Kegiatan')
                    ->relationship('activityStage', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('view_progress')
                    ->label('Lihat Progres')
                    ->icon('heroicon-o-chart-bar')
                    ->color('info')
                    ->button()
                    ->modalHeading(
                        fn($record): string =>
                        'Monitoring Progres - ' . $record->activityStage->code
                    )
                    ->modalDescription(
                        'Rincian realisasi dan penggunaan anggaran setiap kegiatan.'
                    )
                    ->modalWidth('7xl')
                    ->modalContent(function ($record) {
                        $record->loadMissing([
                            'farmerGroup',
                            'activityStage',
                        ]);

                        $items = app(ActivityBudgetService::class)
                            ->getBudgetSummary(
                                (int) $record->farmer_group_id,
                                (int) $record->activity_stage_id
                            );

                        $totalInitialAmount = $items->sum('initial_amount');
                        $totalApprovedAmount = $items->sum('approved_amount');
                        $totalRemainingAmount = $items->sum('remaining_amount');

                        $progress = $totalInitialAmount > 0
                            ? min(
                                100,
                                ($totalApprovedAmount / $totalInitialAmount) * 100
                            )
                            : 0;

                        return view(
                            'filament.tables.columns.activity-budget-progress-detail',
                            [
                                'record' => $record,
                                'items' => $items,
                                'totalInitialAmount' => $totalInitialAmount,
                                'totalApprovedAmount' => $totalApprovedAmount,
                                'totalRemainingAmount' => $totalRemainingAmount,
                                'progress' => $progress,
                            ]
                        );
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
            ])
            ->emptyStateHeading('Belum Ada Data Monitoring')
            ->emptyStateDescription(
                'Data progres akan ditampilkan setelah anggaran kegiatan dibuat.'
            )
            ->emptyStateIcon('heroicon-o-chart-bar');
    }
}
