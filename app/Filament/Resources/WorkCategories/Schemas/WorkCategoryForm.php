<?php

namespace App\Filament\Resources\WorkCategories\Schemas;

use App\Models\ActivityStage;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('activity_stage_id')
                    ->label('Tahapan Kegiatan')
                    ->relationship(
                        name: 'activityStage',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn($query) => $query
                            ->where('is_active', true)
                            ->orderBy('stage_number')
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn(ActivityStage $record): string =>
                        $record->code . ' - ' . $record->name
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('code')
                    ->label('Kode Kelompok')
                    ->placeholder('Contoh: A')
                    ->required()
                    ->maxLength(20),

                TextInput::make('name')
                    ->label('Nama Kelompok Pekerjaan')
                    ->placeholder('Contoh: Tumbang dan Persiapan Lahan')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Urutan Tampilan')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true)
                    ->required(),
            ])
            ->columns(2);
    }
}
