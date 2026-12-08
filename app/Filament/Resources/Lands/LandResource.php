<?php

namespace App\Filament\Resources\Lands;

use App\Filament\Resources\Lands\Pages;
use App\Filament\Resources\Lands\Schemas\LandForm;
use App\Filament\Resources\Lands\Tables\LandsTable;
use App\Models\Land;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class LandResource extends Resource
{
    protected static ?string $model = Land::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Petani';

    protected static ?string $recordTitleAttribute = 'field_number';

    protected static ?string $modelLabel = 'Lahan';

    protected static ?string $pluralModelLabel = 'Data Lahan';

    public static function form(Schema $schema): Schema
    {
        return LandForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LandsTable::configure($table);
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLands::route('/'),
            'create' => Pages\CreateLand::route('/create'),
            'edit' => Pages\EditLand::route('/{record}/edit'),
        ];
    }
}
