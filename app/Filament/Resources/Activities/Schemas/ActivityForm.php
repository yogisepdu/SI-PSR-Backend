<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Models\WorkCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('work_category_id')
                    ->label('Kelompok Pekerjaan')
                    ->relationship(
                        name: 'workCategory',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query) => $query
                            ->where('is_active', true)
                            ->whereHas(
                                'activityStage',
                                fn(Builder $stageQuery) => $stageQuery
                                    ->where('is_active', true)
                            )
                            ->with('activityStage')
                            ->orderBy('activity_stage_id')
                            ->orderBy('sort_order')
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn(WorkCategory $record): string =>
                        $record->activityStage->code
                            . ' / '
                            . $record->code
                            . ' - '
                            . $record->name
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('code')
                    ->label('Kode Kegiatan')
                    ->required()
                    ->maxLength(20)
                    ->placeholder('Contoh: A.01'),

                TextInput::make('name')
                    ->label('Nama Kegiatan')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Masukkan nama kegiatan'),

                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }
}
