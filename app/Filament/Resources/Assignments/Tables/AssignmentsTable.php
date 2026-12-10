<?php

namespace App\Filament\Resources\Assignments\Tables;

use App\Models\Assignment;
use App\Models\Farmer;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Filament\Actions\DeleteAction;

class AssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Petugas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('farmer.name')
                    ->label('Nama Petani')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('farmer.farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('lands_count')
                    ->label('Jumlah Bidang')
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('assigned_at')
                    ->label('Tanggal Penugasan')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn(bool $state): string =>
                        $state ? 'Aktif' : 'Tidak Aktif'
                    )
                    ->color(
                        fn(bool $state): string =>
                        $state ? 'success' : 'gray'
                    ),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Status Penugasan')
                    ->options([
                        1 => 'Aktif',
                        0 => 'Tidak Aktif',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Ubah'),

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

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Penugasan')
                    ->modalDescription('Apakah Anda yakin ingin menghapus penugasan ini? Data petani, petugas, dan bidang lahan tidak akan ikut terhapus.'),
            ]);
    }
}
