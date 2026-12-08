<?php

namespace App\Filament\Resources\ActivityStages\Pages;

use App\Filament\Resources\ActivityStages\ActivityStageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivityStages extends ListRecords
{
    protected static string $resource = ActivityStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Tahapan'),
        ];
    }
}
