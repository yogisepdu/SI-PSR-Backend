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
use Illuminate\Database\Eloquent\Model;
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

    /**
     * Admin dan Super Admin dapat melihat data.
     */
    public static function canViewAny(): bool
    {
        return Auth::user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    /**
     * Admin dan Super Admin dapat menambahkan data.
     */
    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat melihat detail data.
     */
    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat mengedit data.
     */
    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat menghapus data.
     */
    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat menghapus beberapa data sekaligus.
     */
    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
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
