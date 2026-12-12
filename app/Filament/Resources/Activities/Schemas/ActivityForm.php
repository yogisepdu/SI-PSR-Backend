<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Models\WorkCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Jenis Kegiatan')
                    ->description('Lengkapi informasi kelompok pekerjaan dan identitas kegiatan.')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([

                        Select::make('work_category_id')
                            ->label('Kelompok Pekerjaan')
                            ->placeholder('Pilih kelompok pekerjaan')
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
                            ->required()
                            ->native(false),

                        TextInput::make('code')
                            ->label('Kode Kegiatan')
                            ->placeholder('Contoh: A.01')
                            ->required()
                            ->maxLength(20)
                            ->autocomplete(false),

                        TextInput::make('name')
                            ->label('Nama Kegiatan')
                            ->placeholder('Masukkan nama kegiatan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Keterangan')
                            ->placeholder('Masukkan keterangan atau deskripsi kegiatan')
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->helperText('Menentukan urutan tampil kegiatan.')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->minValue(0),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->helperText('Aktifkan agar kegiatan tersedia untuk digunakan.')
                            ->default(true)
                            ->required()
                            ->inline(false),
                    ]),
            ]);
    }
}
