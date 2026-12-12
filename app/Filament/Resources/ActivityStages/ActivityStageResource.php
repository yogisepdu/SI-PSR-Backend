<?php

namespace App\Filament\Resources\ActivityStages;

use App\Filament\Resources\ActivityStages\Pages;
use App\Filament\Resources\ActivityStages\Schemas\ActivityStageForm;
use App\Filament\Resources\ActivityStages\Tables\ActivityStagesTable;
use App\Models\ActivityStage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class ActivityStageResource extends Resource
{
    protected static ?string $model = ActivityStage::class;

    protected static string|BackedEnum|null $navigationIcon =
    Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup =
    'Manajemen Program PSR';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Tahapan Kegiatan';

    protected static ?string $pluralModelLabel = 'Tahapan Kegiatan';

    /**
     * Form Tahapan Kegiatan.
     */
    public static function form(Schema $schema): Schema
    {
        return ActivityStageForm::configure($schema);
    }

    /**
     * Tabel Tahapan Kegiatan.
     */
    public static function table(Table $table): Table
    {
        return ActivityStagesTable::configure($table);
    }

    /**
     * Admin dan Super Admin dapat melihat data.
     */
    public static function canViewAny(): bool
    {
        return Auth::user()?->hasAnyRole([
            'super_admin',
            'admin',
        ]) ?? false;
    }

    /**
     * Admin dan Super Admin dapat melihat detail.
     */
    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat menambahkan data.
     */
    public static function canCreate(): bool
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
     * Penghapusan tetap harus memperhatikan relasi database.
     */
    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }

    /**
     * Admin dan Super Admin dapat menghapus beberapa data.
     */
    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
    }

    /**
     * Halaman Resource.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityStages::route('/'),
            'create' => Pages\CreateActivityStage::route('/create'),
            'edit' => Pages\EditActivityStage::route('/{record}/edit'),
        ];
    }
}
