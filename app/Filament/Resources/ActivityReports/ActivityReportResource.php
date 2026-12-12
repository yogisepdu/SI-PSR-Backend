<?php

namespace App\Filament\Resources\ActivityReports;

use App\Filament\Resources\ActivityReports\Pages\ListActivityReports;
use App\Filament\Resources\ActivityReports\Schemas\ActivityReportForm;
use App\Filament\Resources\ActivityReports\Tables\ActivityReportsTable;
use App\Models\ActivityReport;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;
use BackedEnum;

use App\Filament\Resources\ActivityReports\Pages\ViewActivityReport;

class ActivityReportResource extends Resource
{
    protected static ?string $model = ActivityReport::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-magnifying-glass';

    protected static string|UnitEnum|null $navigationGroup = 'Monitoring Laporan PSR';

    protected static ?string $navigationLabel = 'Pemeriksaan Laporan';

    protected static ?string $modelLabel = 'Laporan Kegiatan';

    protected static ?string $pluralModelLabel = 'Pemeriksaan Laporan';

    protected static ?int $navigationSort = 6;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ActivityReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityReportsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'assignment.user',
                'assignment.farmer.farmerGroup',
                'land.farmer.farmerGroup',
                'activityStage',
                'reviewer',
                'items.activity.workCategory',
                'items.photos',
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityReports::route('/'),
            'view' => ViewActivityReport::route('/{record}'),
        ];
    }
}
