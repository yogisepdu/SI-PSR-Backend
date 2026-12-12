<?php

namespace App\Filament\Resources\Assignments\Tables;

use App\Models\Assignment;
use App\Models\Farmer;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            /*
            |--------------------------------------------------------------------------
            | DEFAULT SORT
            |--------------------------------------------------------------------------
            */

            ->defaultSort('created_at', 'desc')

            /*
            |--------------------------------------------------------------------------
            | KOLOM TABEL
            |--------------------------------------------------------------------------
            */

            ->columns([

                /*
                | Petugas
                */

                TextColumn::make('user.name')
                    ->label('Nama Petugas')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(
                        fn(Assignment $record): ?string =>
                        $record->user?->email
                    ),

                /*
                | Petani
                */

                TextColumn::make('farmer.name')
                    ->label('Nama Petani')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                /*
                | Kelompok Tani
                */

                TextColumn::make('farmer.farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->searchable()
                    ->placeholder('-')
                    ->wrap()
                    ->toggleable(),

                /*
                | Jumlah Bidang
                */

                TextColumn::make('lands_count')
                    ->label('Jumlah Bidang')
                    ->alignCenter()
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(
                        fn($state): string =>
                        number_format((int) $state) . ' Bidang'
                    )
                    ->sortable(),

                /*
                | Tanggal Penugasan
                */

                TextColumn::make('assigned_at')
                    ->label('Tanggal Penugasan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                /*
                | Status Penugasan
                */

                TextColumn::make('is_active')
                    ->label('Status Penugasan')
                    ->badge()
                    ->formatStateUsing(
                        fn(bool $state): string =>
                        $state ? 'Aktif' : 'Tidak Aktif'
                    )
                    ->color(
                        fn(bool $state): string =>
                        $state ? 'success' : 'gray'
                    )
                    ->icon(
                        fn(bool $state): string =>
                        $state
                            ? 'heroicon-o-check-circle'
                            : 'heroicon-o-minus-circle'
                    ),
            ])

            /*
            |--------------------------------------------------------------------------
            | PENGELOMPOKAN BERDASARKAN PETUGAS
            |--------------------------------------------------------------------------
            */

            ->groups([
                Group::make('user.name')
                    ->label('Petugas')
                    ->collapsible(),
            ])
            ->defaultGroup('user.name')

            /*
            |--------------------------------------------------------------------------
            | FILTER
            |--------------------------------------------------------------------------
            */

            ->filters([

                /*
                | Filter Petugas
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
                | Filter Petani
                */

                SelectFilter::make('farmer_id')
                    ->label('Petani')
                    ->relationship('farmer', 'name')
                    ->searchable()
                    ->preload(),

                /*
                | Filter Kelompok Tani
                */

                SelectFilter::make('farmer_group')
                    ->label('Kelompok Tani')
                    ->options(function (): array {
                        return \App\Models\FarmerGroup::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all();
                    })
                    ->searchable()
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'] ?? null,
                            fn(Builder $query, $value): Builder =>
                            $query->whereHas(
                                'farmer',
                                fn(Builder $farmerQuery): Builder =>
                                $farmerQuery->where(
                                    'farmer_group_id',
                                    $value
                                )
                            )
                        );
                    }),

                /*
                | Filter Status
                */

                SelectFilter::make('is_active')
                    ->label('Status Penugasan')
                    ->options([
                        1 => 'Aktif',
                        0 => 'Tidak Aktif',
                    ]),

                /*
                | Filter Tanggal
                */


                Filter::make('assigned_at')
                    ->label('Rentang Tanggal Penugasan')
                    ->schema([
                        DatePicker::make('from')
                            ->label('Tanggal Mulai')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->placeholder('Pilih tanggal mulai'),

                        DatePicker::make('until')
                            ->label('Tanggal Akhir')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->placeholder('Pilih tanggal akhir'),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn(Builder $query, $date): Builder =>
                                $query->whereDate('assigned_at', '>=', $date)
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn(Builder $query, $date): Builder =>
                                $query->whereDate('assigned_at', '<=', $date)
                            );
                    }),

            ])

            /*
            |--------------------------------------------------------------------------
            | TATA LETAK FILTER
            |--------------------------------------------------------------------------
            */

            ->filtersLayout(
                \Filament\Tables\Enums\FiltersLayout::AboveContent
            )

            /*
            |--------------------------------------------------------------------------
            | AKSI PER BARIS
            |--------------------------------------------------------------------------
            */

            ->recordActions([

                /*
                | Ubah Penugasan
                */

                EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square')
                    ->color('info'),

                /*
                | Aktifkan / Nonaktifkan
                */

                Action::make('toggleStatus')
                    ->label(
                        fn(Assignment $record): string =>
                        $record->is_active ? 'Nonaktifkan' : 'Aktifkan'
                    )
                    ->icon(
                        fn(Assignment $record): string =>
                        $record->is_active
                            ? 'heroicon-o-x-circle'
                            : 'heroicon-o-check-circle'
                    )
                    ->color(
                        fn(Assignment $record): string =>
                        $record->is_active ? 'danger' : 'success'
                    )
                    ->requiresConfirmation()
                    ->modalHeading(
                        fn(Assignment $record): string =>
                        $record->is_active
                            ? 'Nonaktifkan Penugasan'
                            : 'Aktifkan Penugasan'
                    )
                    ->modalDescription(
                        fn(Assignment $record): string =>
                        $record->is_active
                            ? 'Apakah Anda yakin ingin menonaktifkan penugasan Petugas ini?'
                            : 'Apakah Anda yakin ingin mengaktifkan kembali penugasan Petugas ini?'
                    )
                    ->modalSubmitActionLabel('Ya, Lanjutkan')
                    ->action(function (Assignment $record): void {
                        DB::transaction(function () use ($record): void {

                            Farmer::query()
                                ->whereKey($record->farmer_id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            $record->refresh();

                            if (! $record->is_active) {
                                $hasOtherActiveAssignment = Assignment::query()
                                    ->where('farmer_id', $record->farmer_id)
                                    ->where('is_active', true)
                                    ->whereKeyNot($record->id)
                                    ->exists();

                                if ($hasOtherActiveAssignment) {
                                    throw ValidationException::withMessages([
                                        'record' => 'Petani ini sudah memiliki penugasan aktif kepada petugas lain.',
                                    ]);
                                }
                            }

                            $record->update([
                                'is_active' => ! $record->is_active,
                            ]);
                        });
                    }),

                /*
                | Hapus Penugasan
                */

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Penugasan')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menghapus penugasan ini? Data petani, petugas, dan bidang lahan tidak akan ikut terhapus.'
                    ),
            ])

            ->toolbarActions([]);
    }
}
