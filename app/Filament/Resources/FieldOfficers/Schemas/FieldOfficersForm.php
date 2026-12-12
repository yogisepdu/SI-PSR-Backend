<?php

namespace App\Filament\Resources\FieldOfficers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FieldOfficerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Petugas')
                ->description(
                    'Masukkan informasi akun petugas lapangan Program PSR.'
                )
                ->schema([

                    TextInput::make('name')
                        ->label('Nama Lengkap Petugas')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Masukkan nama lengkap petugas'),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->placeholder('petugas@email.com'),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Keamanan Akun')
                ->description(
                    'Atur password yang digunakan Petugas untuk login.'
                )
                ->schema([

                    TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->required(
                            fn(string $operation): bool =>
                            $operation === 'create'
                        )
                        ->minLength(8)
                        ->confirmed()
                        ->dehydrated(fn($state): bool => filled($state))
                        ->helperText(
                            'Minimal 8 karakter. Kosongkan saat edit jika tidak ingin mengganti password.'
                        ),

                    TextInput::make('password_confirmation')
                        ->label('Konfirmasi Password')
                        ->password()
                        ->revealable()
                        ->required(
                            fn(string $operation): bool =>
                            $operation === 'create'
                        )
                        ->dehydrated(false),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Status Akun')
                ->description(
                    'Atur apakah Petugas dapat menggunakan akunnya.'
                )
                ->schema([

                    Toggle::make('is_active')
                        ->label('Akun Petugas Aktif')
                        ->default(true)
                        ->required()
                        ->onColor('success')
                        ->offColor('danger')
                        ->helperText(
                            'Nonaktifkan akun jika Petugas tidak lagi bertugas. Riwayat penugasan tetap disimpan.'
                        ),

                ])
                ->columnSpanFull(),

        ]);
    }
}
