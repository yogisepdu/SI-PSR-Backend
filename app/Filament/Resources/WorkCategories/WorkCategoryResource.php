<?php

namespace App\Filament\Resources\WorkCategories;

use App\Filament\Resources\WorkCategories\Pages;
use App\Filament\Resources\WorkCategories\Schemas\WorkCategoryForm;
use App\Filament\Resources\WorkCategories\Tables\WorkCategoriesTable;
use App\Models\WorkCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class WorkCategoryResource extends Resource
{
    protected static ?string $model = WorkCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Program PSR';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Kelompok Pekerjaan';

    protected static ?string $pluralModelLabel = 'Kelompok Pekerjaan';

    public static function form(Schema $schema): Schema
    {
        return WorkCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkCategoriesTable::configure($table);
    }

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
        return Auth::user()?->hasRole('super_admin') ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->hasRole('super_admin') ?? false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkCategories::route('/'),
            'create' => Pages\CreateWorkCategory::route('/create'),
            'edit' => Pages\EditWorkCategory::route('/{record}/edit'),
        ];
    }
}
