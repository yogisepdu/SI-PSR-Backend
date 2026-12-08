<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('name')
                    ->label('Nama Pengguna')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'admin' => 'info',
                        'petugas' => 'success',
                        default => 'gray',
                    }),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

            ])
            ->defaultSort('created_at', 'desc')
            ->actions([

                EditAction::make()
                    ->label('Edit')
                    ->visible(
                        fn(User $record): bool =>
                        UserResource::canEdit($record)
                    ),

                DeleteAction::make()
                    ->label('Hapus')
                    ->visible(
                        fn(User $record): bool =>
                        UserResource::canDelete($record)
                    ),

            ])
            ->emptyStateHeading('Belum Ada Akun Pengguna')
            ->emptyStateDescription(
                'Silakan buat akun pengguna baru untuk mulai mengelola akses sistem.'
            )
            ->emptyStateIcon('heroicon-o-users');
    }
}
