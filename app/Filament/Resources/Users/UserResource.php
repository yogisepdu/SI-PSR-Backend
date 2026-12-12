<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UserTable;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Manajemen Akun';

    protected static ?string $modelLabel = 'Akun Pengguna';

    protected static ?string $pluralModelLabel = 'Daftar Akun';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Akses';

    protected static ?int $navigationSort = 1;

    /**
     * Hanya Super Admin yang dapat melihat menu ini.
     */
    public static function canViewAny(): bool
    {
        return Auth::user()?->hasRole('super_admin') ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->hasRole('super_admin') ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->hasRole('super_admin')
            && $record instanceof User
            && $record->hasAnyRole(['super_admin', 'admin']);
    }

    public static function canDelete($record): bool
    {
        $user = Auth::user();

        if (
            ! $user?->hasRole('super_admin')
            || ! $record instanceof User
        ) {
            return false;
        }

        if (! $record->hasAnyRole(['super_admin', 'admin'])) {
            return false;
        }

        // Tidak boleh menghapus akun sendiri.
        if ($user->id === $record->id) {
            return false;
        }

        // Tidak boleh menghapus Super Admin terakhir.
        if (
            $record->hasRole('super_admin')
            && User::role('super_admin')->count() <= 1
        ) {
            return false;
        }

        return true;
    }

    /**
     * Batasi query hanya untuk akun Super Admin dan Admin.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('roles', function (Builder $query) {
                $query->whereIn('name', [
                    'super_admin',
                    'admin',
                ]);
            });
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
