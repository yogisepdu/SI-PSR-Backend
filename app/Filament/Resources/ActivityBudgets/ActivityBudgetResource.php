<?php

namespace App\Filament\Resources\ActivityBudgets;

use App\Filament\Resources\ActivityBudgets\Pages;
use App\Filament\Resources\ActivityBudgets\Schemas\ActivityBudgetForm;
use App\Filament\Resources\ActivityBudgets\Tables\ActivityBudgetsTable;
use App\Models\ActivityBudget;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ActivityBudgetResource extends Resource
{
    protected static ?string $model = ActivityBudget::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Program PSR';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getModelLabel(): string
    {
        return 'Anggaran Kegiatan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Anggaran Kegiatan';
    }

    public static function getNavigationLabel(): string
    {
        return 'Anggaran Kegiatan';
    }

    public static function form(Schema $schema): Schema
    {
        return ActivityBudgetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityBudgetsTable::configure($table);
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'farmerGroup',
                'activityStage',
            ])
            ->withCount('items')
            ->withSum('items', 'amount');
    }


    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user !== null
            && (
                $user->hasRole('super_admin')
                || $user->hasRole('admin')
            );
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityBudgets::route('/'),
            'create' => Pages\CreateActivityBudget::route('/create'),
            'edit' => Pages\EditActivityBudget::route('/{record}/edit'),
        ];
    }
}
