<?php

namespace App\Filament\Resources\Farmers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FarmerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Petani')
                    ->description('Masukkan identitas dan alamat petani.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Petani')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Masukkan nama lengkap petani'),

                        Select::make('farmer_group_id')
                            ->label('Kelompok Tani')
                            ->relationship(
                                name: 'farmerGroup',
                                titleAttribute: 'name'
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Pilih kelompok tani'),

                        TextInput::make('nik')
                            ->label('NIK')
                            ->required()
                            ->length(16)
                            ->rule('digits:16')
                            ->unique(ignoreRecord: true)
                            ->placeholder('Masukkan 16 digit NIK')
                            ->helperText('NIK harus terdiri dari 16 digit dan tidak boleh sama dengan petani lain.'),

                        TextInput::make('family_card_number')
                            ->label('Nomor Kartu Keluarga')
                            ->required()
                            ->length(16)
                            ->rule('digits:16')
                            ->placeholder('Masukkan 16 digit nomor KK'),

                        Textarea::make('address')
                            ->label('Alamat Petani')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Masukkan alamat lengkap petani'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
