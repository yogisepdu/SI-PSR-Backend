<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Pengguna')
                ->description('Masukkan informasi akun administrator.')
                ->schema([

                    TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Masukkan nama lengkap'),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->placeholder('nama@email.com'),

                    Select::make('role_name')
                        ->label('Role Pengguna')
                        ->options([
                            'super_admin' => 'Super Admin',
                            'admin' => 'Administrator',
                        ])
                        ->afterStateHydrated(
                            function (Select $component, ?User $record) {
                                $component->state(
                                    $record?->getRoleNames()->first()
                                );
                            }
                        )
                        ->required()
                        ->native(false)
                        ->searchable()
                        ->helperText(
                            'Hanya tersedia role Super Admin dan Administrator.'
                        ),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Keamanan Akun')
                ->description('Atur password untuk login ke sistem.')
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
                ->schema([

                    Toggle::make('is_active')
                        ->label('Akun Aktif')
                        ->default(true)
                        ->onColor('success')
                        ->offColor('danger')
                        ->required()
                        ->helperText(
                            'Akun nonaktif tidak dapat login ke panel admin.'
                        ),

                ])
                ->columnSpanFull(),

        ]);
    }
}
