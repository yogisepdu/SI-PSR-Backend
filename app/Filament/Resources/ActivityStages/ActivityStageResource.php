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
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class ActivityStageResource extends Resource
{
    protected static ?string $model = ActivityStage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Program PSR';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Tahapan Kegiatan';

    protected static ?string $pluralModelLabel = 'Tahapan Kegiatan';

    public static function form(Schema $schema): Schema
    {
        return ActivityStageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityStagesTable::configure($table);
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
            'index' => Pages\ListActivityStages::route('/'),
            'create' => Pages\CreateActivityStage::route('/create'),
            'edit' => Pages\EditActivityStage::route('/{record}/edit'),
        ];
    }
}
