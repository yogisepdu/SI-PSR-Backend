<?php

namespace App\Filament\Resources\FieldOfficers;

use App\Filament\Resources\FieldOfficers\Pages;
use App\Filament\Resources\FieldOfficers\Schemas\FieldOfficerForm;
use App\Filament\Resources\FieldOfficers\Schemas\FieldOfficersForm;
use App\Filament\Resources\FieldOfficers\Tables\FieldOfficersTable;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class FieldOfficerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Manajemen Akun Petugas';

    protected static ?string $modelLabel = 'Akun Petugas';

    protected static ?string $pluralModelLabel = 'Daftar Akun Petugas';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Akses';


    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return Auth::user()?->hasAnyRole([
            'super_admin',
            'admin',
        ]) ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->hasAnyRole([
            'super_admin',
            'admin',
        ]) ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->hasAnyRole([
            'super_admin',
            'admin',
        ])
            && $record instanceof User
            && $record->hasRole('petugas');
    }

    /**
     * Penghapusan dinonaktifkan agar riwayat penugasan
     * dan laporan Petugas tetap terjaga.
     */
    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('roles', function (Builder $query) {
                $query->where('name', 'petugas');
            });
    }

    public static function form(Schema $schema): Schema
    {
        return FieldOfficerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FieldOfficersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFieldOfficers::route('/'),
            'create' => Pages\CreateFieldOfficer::route('/create'),
            'edit' => Pages\EditFieldOfficer::route('/{record}/edit'),
        ];
    }
}
