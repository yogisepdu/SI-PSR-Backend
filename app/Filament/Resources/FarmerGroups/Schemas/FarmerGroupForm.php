<?php

namespace App\Filament\Resources\FarmerGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FarmerGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kelompok Tani')
                    ->description('Masukkan informasi identitas dan kepengurusan kelompok tani.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kelompok Tani')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Kelompok Tani Makmur'),

                        TextInput::make('leader_name')
                            ->label('Nama Ketua Kelompok')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Masukkan nama ketua kelompok'),

                        TextInput::make('leader_phone')
                            ->label('Nomor Telepon Ketua')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('Contoh: 081234567890'),

                        Textarea::make('address')
                            ->label('Alamat Kelompok Tani')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Masukkan alamat lengkap kelompok tani'),

                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Catatan tambahan (opsional)'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
