<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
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
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'super_admin' => 'Super Admin',
                        'admin' => 'Administrator',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'admin' => 'info',
                        default => 'gray',
                    }),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

            ])
            ->filters([

                SelectFilter::make('is_active')
                    ->label('Status Akun')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Nonaktif',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value'] !== null && $data['value'] !== '') {
                            $query->where(
                                'is_active',
                                (bool) $data['value']
                            );
                        }
                    }),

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
            ->emptyStateHeading('Belum Ada Akun Administrator')
            ->emptyStateDescription(
                'Belum ada akun Super Admin atau Administrator yang terdaftar.'
            )
            ->emptyStateIcon('heroicon-o-users');
    }
}
