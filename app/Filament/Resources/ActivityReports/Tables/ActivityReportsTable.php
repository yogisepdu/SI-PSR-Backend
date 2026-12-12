<?php

namespace App\Filament\Resources\ActivityReports\Tables;

use App\Models\ActivityReport;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActivityReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // Laporan terbaru ditampilkan terlebih dahulu.
            ->defaultSort('report_date', 'desc')

            ->columns([
                /*
                |--------------------------------------------------------------------------
                | TANGGAL LAPORAN
                |--------------------------------------------------------------------------
                */

                TextColumn::make('report_date')
                    ->label('Tanggal Laporan')
                    ->date('d F Y')
                    ->sortable()
                    ->searchable()
                    ->weight('semibold'),

                /*
                |--------------------------------------------------------------------------
                | PETUGAS
                |--------------------------------------------------------------------------
                */

                TextColumn::make('user.name')
                    ->label('Nama Petugas')
                    ->searchable()
                    ->sortable()
                    ->description(
                        fn(ActivityReport $record): ?string =>
                        $record->user?->email
                    ),

                /*
                |--------------------------------------------------------------------------
                | DATA PETANI
                |--------------------------------------------------------------------------
                */

                TextColumn::make('assignment.farmer.name')
                    ->label('Nama Petani')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('assignment.farmer.farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('land.field_number')
                    ->label('Nomor Bidang')
                    ->searchable()
                    ->toggleable(),

                /*
                |--------------------------------------------------------------------------
                | TAHAPAN KEGIATAN
                |--------------------------------------------------------------------------
                */

                TextColumn::make('activityStage.name')
                    ->label('Tahapan')
                    ->description(
                        fn(ActivityReport $record): ?string =>
                        $record->activityStage?->code
                    )
                    ->toggleable(),

                TextColumn::make('items_count')
                    ->label('Jumlah Kegiatan')
                    ->counts('items')
                    ->alignCenter()
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | STATUS LAPORAN
                |--------------------------------------------------------------------------
                */

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn(?string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'submitted' => 'Menunggu Pemeriksaan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => ucfirst($state ?? '-'),
                    })
                    ->color(fn(?string $state): string => match ($state) {
                        'draft' => 'gray',
                        'submitted' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),

                /*
                |--------------------------------------------------------------------------
                | INFORMASI PEMERIKSAAN
                |--------------------------------------------------------------------------
                */

                TextColumn::make('submitted_at')
                    ->label('Dikirim Pada')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('reviewer.name')
                    ->label('Diperiksa Oleh')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            /*
            |--------------------------------------------------------------------------
            | FILTER TABEL
            |--------------------------------------------------------------------------
            */

            ->filters([
                /*
                | Filter berdasarkan rentang tanggal
                */

                Filter::make('report_date')
                    ->label('Rentang Tanggal Laporan')
                    ->schema([
                        DatePicker::make('from')
                            ->label('Tanggal Mulai')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        DatePicker::make('until')
                            ->label('Tanggal Akhir')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn(Builder $query, $date): Builder =>
                                $query->whereDate('report_date', '>=', $date)
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn(Builder $query, $date): Builder =>
                                $query->whereDate('report_date', '<=', $date)
                            );
                    }),

                /*
                | Filter berdasarkan Petugas
                */

                SelectFilter::make('user_id')
                    ->label('Petugas')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query): Builder =>
                        $query->whereHas('roles', function (Builder $roleQuery) {
                            $roleQuery->where('name', 'petugas');
                        })
                    )
                    ->searchable()
                    ->preload(),

                /*
                | Filter berdasarkan status
                */

                SelectFilter::make('status')
                    ->label('Status Laporan')
                    ->options([
                        'draft' => 'Draft',
                        'submitted' => 'Menunggu Pemeriksaan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),

                /*
                | Filter berdasarkan tahapan
                */

                SelectFilter::make('activity_stage_id')
                    ->label('Tahapan Kegiatan')
                    ->relationship('activityStage', 'name')
                    ->searchable()
                    ->preload(),
            ])

            /*
            |--------------------------------------------------------------------------
            | TATA LETAK FILTER
            |--------------------------------------------------------------------------
            */

            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)

            /*
            |--------------------------------------------------------------------------
            | AKSI TABEL
            |--------------------------------------------------------------------------
            */

            ->recordActions([
                ViewAction::make()
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('info'),
            ])

            ->toolbarActions([]);
    }
}
