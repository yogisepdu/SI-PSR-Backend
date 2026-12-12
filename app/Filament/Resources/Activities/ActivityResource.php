<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Resources\Activities\Pages;
use App\Filament\Resources\Activities\Schemas\ActivityForm;
use App\Filament\Resources\Activities\Tables\ActivitiesTable;
use App\Models\Activity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Program PSR';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return 'Jenis Kegiatan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Master Jenis Kegiatan';
    }

    public static function getNavigationLabel(): string
    {
        return 'Jenis Kegiatan';
    }

    public static function form(Schema $schema): Schema
    {
        return ActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivitiesTable::configure($table);
    }

    /**
     * Admin dan Super Admin dapat melihat daftar kegiatan.
     */
    public static function canViewAny(): bool
    {
        return Auth::user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    /**
     * Admin dan Super Admin dapat menambahkan kegiatan.
     */
    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat melihat detail kegiatan.
     */
    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat mengedit kegiatan.
     */
    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat menghapus kegiatan.
     */
    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat menghapus beberapa kegiatan sekaligus.
     */
    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivities::route('/'),
            'create' => Pages\CreateActivity::route('/create'),
            'edit' => Pages\EditActivity::route('/{record}/edit'),
        ];
    }
}
