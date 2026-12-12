<?php

namespace App\Filament\Resources\FieldOfficers\Tables;

use App\Filament\Resources\FieldOfficers\FieldOfficerResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FieldOfficersTable
{
    public static function configure(Table $table): Table
    {
        return $table

            // Baris tabel tidak membuka halaman Edit ketika diklik.
            ->recordUrl(null)

            ->columns([

                TextColumn::make('name')
                    ->label('Nama Petugas')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn(User $record): string => 'Petugas Lapangan PSR'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Email berhasil disalin'),

                IconColumn::make('is_active')
                    ->label('Status Akun')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->alignCenter(),

                TextColumn::make('assignments_count')
                    ->label('Jumlah Penugasan')
                    ->counts('assignments')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('activity_reports_count')
                    ->label('Jumlah Laporan')
                    ->counts('activityReports')
                    ->badge()
                    ->color('success')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),

            ])

            ->filters([

                SelectFilter::make('is_active')
                    ->label('Status Akun')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Nonaktif',
                    ])
                    ->query(function ($query, array $data) {
                        if (
                            $data['value'] !== null
                            && $data['value'] !== ''
                        ) {
                            $query->where(
                                'is_active',
                                (bool) $data['value']
                            );
                        }
                    }),

            ])

            ->defaultSort('created_at', 'desc')

            ->actions([

                /*
                 * EDIT PETUGAS
                 */
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->visible(
                        fn(User $record): bool =>
                        FieldOfficerResource::canEdit($record)
                    ),

                /*
                 * AKTIF / NONAKTIF PETUGAS
                 */
                Action::make('toggleStatus')
                    ->label(
                        fn(User $record): string =>
                        $record->is_active
                            ? 'Nonaktifkan'
                            : 'Aktifkan'
                    )
                    ->icon(
                        fn(User $record): string =>
                        $record->is_active
                            ? 'heroicon-o-no-symbol'
                            : 'heroicon-o-check-circle'
                    )
                    ->color(
                        fn(User $record): string =>
                        $record->is_active
                            ? 'danger'
                            : 'success'
                    )
                    ->requiresConfirmation()
                    ->modalHeading(
                        fn(User $record): string =>
                        $record->is_active
                            ? 'Nonaktifkan Akun Petugas?'
                            : 'Aktifkan Akun Petugas?'
                    )
                    ->modalDescription(
                        fn(User $record): string =>
                        $record->is_active
                            ? 'Petugas tidak akan dapat menggunakan akun ini untuk login.'
                            : 'Petugas akan dapat menggunakan kembali akun ini.'
                    )
                    ->modalSubmitActionLabel('Ya, Lanjutkan')
                    ->action(function (User $record): void {

                        if (! FieldOfficerResource::canEdit($record)) {
                            abort(403);
                        }

                        $record->update([
                            'is_active' => ! $record->is_active,
                        ]);

                        Notification::make()
                            ->success()
                            ->title(
                                $record->is_active
                                    ? 'Akun Petugas Diaktifkan'
                                    : 'Akun Petugas Dinonaktifkan'
                            )
                            ->body(
                                'Status akun Petugas berhasil diperbarui.'
                            )
                            ->send();
                    }),

                /*
                 * HAPUS PETUGAS
                 */
                Action::make('delete')
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Akun Petugas?')
                    ->modalDescription(
                        'Akun Petugas akan dihapus permanen. Data yang sudah memiliki riwayat penugasan atau laporan tidak dapat dihapus.'
                    )
                    ->modalSubmitActionLabel('Ya, Hapus Akun')
                    ->visible(
                        fn(User $record): bool =>
                        FieldOfficerResource::canEdit($record)
                    )
                    ->action(function (User $record): void {

                        if (! FieldOfficerResource::canEdit($record)) {
                            abort(403);
                        }

                        // Periksa riwayat penugasan.
                        $hasAssignments = $record
                            ->assignments()
                            ->exists();

                        // Periksa riwayat laporan.
                        $hasReports = $record
                            ->activityReports()
                            ->exists();

                        if ($hasAssignments || $hasReports) {

                            Notification::make()
                                ->danger()
                                ->title('Akun Tidak Dapat Dihapus')
                                ->body(
                                    'Petugas ini sudah memiliki riwayat penugasan atau laporan. Silakan nonaktifkan akun untuk mempertahankan riwayat data.'
                                )
                                ->persistent()
                                ->send();

                            return;
                        }

                        $record->delete();

                        Notification::make()
                            ->success()
                            ->title('Akun Petugas Berhasil Dihapus')
                            ->body(
                                'Data akun Petugas berhasil dihapus secara permanen.'
                            )
                            ->send();
                    }),

            ])

            ->emptyStateHeading('Belum Ada Akun Petugas')
            ->emptyStateDescription(
                'Silakan tambahkan akun petugas lapangan untuk mulai melakukan penugasan.'
            )
            ->emptyStateIcon('heroicon-o-user-group');
    }
}
