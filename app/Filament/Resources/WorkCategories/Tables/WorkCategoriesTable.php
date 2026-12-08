<?php

namespace App\Filament\Resources\WorkCategories\Tables;

use App\Models\WorkCategory;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class WorkCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Nama Kelompok Pekerjaan')
                    ->weight('medium')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->alignCenter()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->groups([
                Group::make('activity_stage_id')
                    ->label('Tahapan')
                    ->getTitleFromRecordUsing(
                        fn(WorkCategory $record): string =>
                        $record->activityStage->code
                            . ' — '
                            . $record->activityStage->name
                    )
                    ->collapsible(),
            ])

            ->defaultGroup('activity_stage_id')

            // Sembunyikan dropdown pengaturan grouping
            ->groupingSettingsHidden()

            ->defaultSort('activity_stage_id', 'asc')

            ->recordActions([
                EditAction::make()
                    ->label('Ubah'),

                DeleteAction::make()
                    ->label('Hapus'),
            ]);
    }
}
