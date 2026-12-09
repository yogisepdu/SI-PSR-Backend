<?php

namespace App\Filament\Resources\Lands\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

use Filament\Forms\Components\Repeater;

class LandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Bidang Lahan')
                    ->description('Masukkan identitas bidang dan data kepemilikan lahan.')
                    ->schema([
                        TextInput::make('field_number')
                            ->label('No. Bidang')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Masukkan nomor bidang'),




                        Select::make('farmer_id')
                            ->label('Nama Pemilik')
                            ->relationship(
                                name: 'farmer',
                                titleAttribute: 'name'
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Pilih nama petani'),

                        TextInput::make('area')
                            ->label('Luas Lahan (Ha)')
                            ->numeric()
                            ->required()
                            ->minValue(0.01)
                            ->step(0.01)
                            ->placeholder('Contoh: 2.50'),

                        TextInput::make('document_number')
                            ->label('Nomor Surat')
                            ->maxLength(100)
                            ->placeholder('Masukkan nomor surat'),

                        TextInput::make('shm_number')
                            ->label('No. SHM')
                            ->maxLength(100)
                            ->placeholder('Masukkan nomor SHM'),

                        Textarea::make('address')
                            ->label('Alamat Lahan')
                            ->placeholder('Masukkan alamat atau lokasi lahan pekebun')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),


                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Keterangan tambahan mengenai lahan'),
                    ])
                    ->columns(2),

                Section::make('Koordinat Lahan')
                    ->description('Masukkan koordinat GPS menggunakan sistem WGS84 (Longitude dan Latitude).')
                    ->schema([
                        TextInput::make('x')
                            ->label('X - Longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->step('0.00000001')
                            ->placeholder('Contoh: 101.44781234')
                            ->helperText('Longitude titik pertama.'),

                        TextInput::make('y')
                            ->label('Y - Latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->step('0.00000001')
                            ->placeholder('Contoh: 0.50781234')
                            ->helperText('Latitude titik pertama.'),

                        TextInput::make('x_1')
                            ->label('X_1 - Longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->step('0.00000001')
                            ->placeholder('Contoh: 101.44801234')
                            ->helperText('Longitude titik kedua.'),

                        TextInput::make('y_1')
                            ->label('Y_1 - Latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->step('0.00000001')
                            ->placeholder('Contoh: 0.50801234')
                            ->helperText('Latitude titik kedua.'),

                        Repeater::make('coordinates')
                            ->label('Koordinat Lahan')
                            ->relationship('coordinates')
                            ->schema([
                                TextInput::make('x')
                                    ->label('X')
                                    ->numeric()
                                    ->required(),

                                TextInput::make('y')
                                    ->label('Y')
                                    ->numeric()
                                    ->required(),

                                TextInput::make('x_1')
                                    ->label('Longitude (X_1)')
                                    ->numeric()
                                    ->required(),

                                TextInput::make('y_1')
                                    ->label('Latitude (Y_1)')
                                    ->numeric()
                                    ->required(),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->addActionLabel('Tambah Titik Koordinat')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),
            ]);
    }
}
