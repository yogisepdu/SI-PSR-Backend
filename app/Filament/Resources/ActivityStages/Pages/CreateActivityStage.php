<?php

namespace App\Filament\Resources\ActivityStages\Pages;

use App\Filament\Resources\ActivityStages\ActivityStageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActivityStage extends CreateRecord
{
    protected static string $resource = ActivityStageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
