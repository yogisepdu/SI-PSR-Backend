<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Models\ActivityStage;
use Filament\Actions\CreateAction;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab as TabsTab;
use Illuminate\Database\Eloquent\Builder;

class ListActivities extends ListRecords
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Jenis Kegiatan'),
        ];
    }


    public function getTabs(): array
    {
        $tabs = [
            'semua' => TabsTab::make('Semua Tahapan'),
        ];

        $stages = ActivityStage::query()
            ->where('is_active', true)
            ->orderBy('stage_number')
            ->get();

        foreach ($stages as $stage) {
            $tabs['stage-' . $stage->id] = TabsTab::make(
                $stage->code . ' — ' . $stage->name
            )
                ->modifyQueryUsing(
                    fn(Builder $query) => $query->whereHas(
                        'workCategory',
                        fn(Builder $categoryQuery) => $categoryQuery
                            ->where('activity_stage_id', $stage->id)
                    )
                );
        }

        return $tabs;
    }
}
