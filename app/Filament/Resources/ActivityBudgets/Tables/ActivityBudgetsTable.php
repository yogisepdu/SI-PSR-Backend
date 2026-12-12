<?php

namespace App\Filament\Resources\ActivityBudgets\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;

class ActivityBudgetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([
                TextColumn::make('farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),

                TextColumn::make('activityStage.code')
                    ->label('Tahapan')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('activityStage.name')
                    ->label('Nama Tahapan')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('area_snapshot')
                    ->label('Luas Areal')
                    ->numeric(decimalPlaces: 4, decimalSeparator: ',', thousandsSeparator: '.')
                    ->suffix(' Ha')
                    ->sortable()
                    ->alignEnd(),

                TextColumn::make('items_count')
                    ->label('Jumlah Kegiatan')
                    ->counts('items')
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),

                TextColumn::make('items_sum_amount')
                    ->label('Total Anggaran')
                    ->formatStateUsing(
                        fn($state): string =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->weight('bold')
                    ->color('success')
                    ->sortable()
                    ->alignEnd(),


                TextColumn::make('monitoring_progress')
                    ->label('Progres Tahapan')
                    ->state(function ($record): string {
                        $items = app(\App\Services\ActivityBudgetService::class)
                            ->getBudgetSummary(
                                (int) $record->farmer_group_id,
                                (int) $record->activity_stage_id
                            );

                        $totalInitialAmount = $items->sum('initial_amount');
                        $totalApprovedAmount = $items->sum('approved_amount');

                        $progress = $totalInitialAmount > 0
                            ? ($totalApprovedAmount / $totalInitialAmount) * 100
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
                    ->alignCenter()
                    ->searchable(false),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->defaultSort('created_at', 'desc')

            ->recordActions([
                ViewAction::make()
                    ->label('Lihat Rincian')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(
                        fn($record): string =>
                        'Rincian Anggaran ' . $record->activityStage->code
                    )
                    ->modalWidth('7xl')
                    ->infolist([
                        // BAGIAN 1: RINGKASAN ANGGARAN
                        Section::make('Ringkasan Anggaran')
                            ->description('Informasi umum kelompok tani dan tahapan kegiatan.')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                TextEntry::make('farmerGroup.name')
                                    ->label('Kelompok Tani')
                                    ->weight('bold')
                                    ->columnSpan(2),

                                TextEntry::make('activityStage.code')
                                    ->label('Kode Tahapan')
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('activityStage.name')
                                    ->label('Nama Tahapan')
                                    ->weight('medium'),

                                TextEntry::make('area_snapshot')
                                    ->label('Luas Areal')
                                    ->formatStateUsing(
                                        fn($state): string =>
                                        rtrim(rtrim(number_format((float) $state, 4, ',', '.'), '0'), ',') . ' Ha'
                                    ),

                                TextEntry::make('items_count')
                                    ->label('Jumlah Kegiatan')
                                    ->state(fn($record): string => $record->items->count() . ' Kegiatan')
                                    ->badge()
                                    ->color('gray'),

                                TextEntry::make('items_sum_amount')
                                    ->label('Total Anggaran')
                                    ->state(
                                        fn($record): string =>
                                        'Rp ' . number_format(
                                            (float) $record->items->sum('amount'),
                                            0,
                                            ',',
                                            '.'
                                        )
                                    )
                                    ->weight('bold')
                                    ->color('success')
                                    ->size('lg')
                                    ->columnSpan(2),
                            ])
                            ->columns(4),

                        // BAGIAN 2: RINCIAN KEGIATAN
                        Section::make('Rincian Kegiatan')
                            ->description('Daftar pekerjaan beserta volume, satuan, harga satuan, dan jumlah anggaran.')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->schema([
                                RepeatableEntry::make('items')
                                    ->hiddenLabel()
                                    ->schema([
                                        // IDENTITAS KEGIATAN
                                        ComponentsGrid::make(12)
                                            ->schema([
                                                TextEntry::make('activity.workCategory.code')
                                                    ->label('Kode Kelompok')
                                                    ->badge()
                                                    ->color('info')
                                                    ->columnSpan(2),

                                                TextEntry::make('activity.workCategory.name')
                                                    ->label('Kelompok Pekerjaan')
                                                    ->weight('medium')
                                                    ->columnSpan(5),

                                                TextEntry::make('activity.code')
                                                    ->label('Kode Kegiatan')
                                                    ->badge()
                                                    ->color('gray')
                                                    ->columnSpan(2),

                                                TextEntry::make('activity.name')
                                                    ->label('Nama Kegiatan')
                                                    ->weight('bold')
                                                    ->columnSpan(12),
                                            ]),

                                        // INFORMASI VOLUME DAN BIAYA
                                        ComponentsGrid::make(12)
                                            ->schema([
                                                TextEntry::make('norm')
                                                    ->label('Norma / Standar')
                                                    ->placeholder('-')
                                                    ->columnSpan(4),

                                                TextEntry::make('volume')
                                                    ->label('Volume')
                                                    ->formatStateUsing(
                                                        fn($state): string =>
                                                        rtrim(
                                                            rtrim(number_format((float) $state, 4, ',', '.'), '0'),
                                                            ','
                                                        )
                                                    )
                                                    ->weight('medium')
                                                    ->columnSpan(2),

                                                TextEntry::make('unit')
                                                    ->label('Satuan')
                                                    ->placeholder('-')
                                                    ->weight('medium')
                                                    ->columnSpan(2),

                                                TextEntry::make('unit_price')
                                                    ->label('Harga Satuan')
                                                    ->formatStateUsing(
                                                        fn($state): string =>
                                                        'Rp ' . number_format((float) $state, 0, ',', '.')
                                                    )
                                                    ->columnSpan(2),

                                                TextEntry::make('amount')
                                                    ->label('Jumlah Anggaran')
                                                    ->formatStateUsing(
                                                        fn($state): string =>
                                                        'Rp ' . number_format((float) $state, 0, ',', '.')
                                                    )
                                                    ->weight('bold')
                                                    ->color('success')
                                                    ->columnSpan(2),
                                            ]),
                                    ])
                                    ->columns(1)
                                    ->contained(),
                            ]),
                    ])
                    ->record(function ($record) {
                        return $record->load([
                            'farmerGroup',
                            'activityStage',
                            'items.activity.workCategory',
                            'items.activity.workCategory.activityStage',
                        ]);
                    }),

                Action::make('download_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->button()
                    ->url(
                        fn($record): string => route(
                            'admin.activity-budgets.pdf',
                            $record
                        )
                    )
                    ->openUrlInNewTab(false),

                Action::make('download_excel')
                    ->label('Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->button()
                    ->url(
                        fn($record): string => route(
                            'admin.activity-budgets.excel',
                            $record
                        )
                    )
                    ->openUrlInNewTab(false),

                EditAction::make()
                    ->label('Ubah'),

                DeleteAction::make()
                    ->label('Hapus'),
            ]);
    }

    private static function formatVolume(float $value): string
    {
        return rtrim(
            rtrim(number_format($value, 4, ',', '.'), '0'),
            ','
        );
    }
}
