<?php

namespace App\Filament\Resources\Farmers\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class FarmersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex()
                    ->alignCenter()
                    ->width('60px'),

                TextColumn::make('name')
                    ->label('Nama Petani')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn($record) => 'ID Petani: ' . $record->id),

                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('NIK berhasil disalin')
                    ->placeholder('-'),

                TextColumn::make('family_card_number')
                    ->label('Nomor KK')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor KK berhasil disalin')
                    ->placeholder('-'),

                TextColumn::make('farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(40)
                    ->tooltip(fn($record) => $record->address)
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('Tanggal Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            // Pengelompokan berdasarkan Kelompok Tani
            ->groups([
                Group::make('farmerGroup.name')
                    ->label('Kelompok Tani')
                    ->collapsible()
                    ->titlePrefixedWithLabel(false),
            ])

            // Kelompok Tani menjadi pengelompokan utama
            ->defaultGroup('farmerGroup.name')

            // Tampilan tabel
            ->striped()
            ->defaultSort('name', 'asc')

            // Pengaturan pagination
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25)

            // Tombol aksi
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square')
                    ->color('warning'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Data Petani')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menghapus data petani ini? Data yang dihapus tidak dapat dikembalikan.'
                    )
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal'),
            ]);
    }
}
