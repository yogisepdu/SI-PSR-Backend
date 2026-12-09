<?php

namespace App\Filament\Resources\Lands\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

use Filament\Actions\Action;

class LandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('field_number')
                    ->label('No. Bidang')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('farmer.name')
                    ->label('Nama Pemilik')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('area')
                    ->label('Luas')
                    ->formatStateUsing(
                        fn($state): string => number_format(
                            (float) $state,
                            2,
                            ',',
                            '.'
                        ) . ' Ha'
                    )
                    ->sortable(),

                TextColumn::make('shm_number')
                    ->label('No. SHM')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('document_number')
                    ->label('Nomor Surat')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(35)
                    ->placeholder('-')
                    ->searchable(),
            ])
            ->groups([
                Group::make('farmer.name')
                    ->label('Nama Pemilik')
                    ->collapsible(),
            ])
            ->defaultGroup('farmer.name')
            ->defaultSort('field_number', 'asc')
            ->headerActions([
                Action::make('export_pdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->button()
                    ->url(route('admin.lands.export.pdf')),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Data Lahan')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menghapus data lahan ini?'
                    ),
            ]);
    }
}
