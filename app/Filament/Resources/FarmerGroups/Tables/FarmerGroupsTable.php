<?php

namespace App\Filament\Resources\FarmerGroups\Tables;

use App\Models\FarmerGroup;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FarmerGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('name')
                    ->label('Nama Kelompok Tani')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('leader_name')
                    ->label('Nama Ketua')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('leader_phone')
                    ->label('Nomor Telepon')
                    ->placeholder('-'),

                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('farmers_count')
                    ->label('Jumlah Petani')
                    ->counts('farmers')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->visible(
                        fn(FarmerGroup $record): bool =>
                        ! $record->farmers()->exists()
                    )
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Kelompok Tani')
                    ->modalDescription('Apakah Anda yakin ingin menghapus kelompok tani ini?'),
            ]);
    }
}
