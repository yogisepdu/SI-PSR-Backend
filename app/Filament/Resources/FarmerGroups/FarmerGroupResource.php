<?php

namespace App\Filament\Resources\FarmerGroups;

use App\Filament\Resources\FarmerGroups\Pages;
use App\Filament\Resources\FarmerGroups\Schemas\FarmerGroupForm;
use App\Filament\Resources\FarmerGroups\Tables\FarmerGroupsTable;
use App\Models\FarmerGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FarmerGroupResource extends Resource
{
    protected static ?string $model = FarmerGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Petani';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Kelompok Tani';

    protected static ?string $pluralModelLabel = 'Kelompok Tani';

    public static function form(Schema $schema): Schema
    {
        return FarmerGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FarmerGroupsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFarmerGroups::route('/'),
            'create' => Pages\CreateFarmerGroup::route('/create'),
            'edit' => Pages\EditFarmerGroup::route('/{record}/edit'),
        ];
    }
}
