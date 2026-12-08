<?php

namespace App\Filament\Resources\ActivityStages\Pages;

use App\Filament\Resources\ActivityStages\ActivityStageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditActivityStage extends EditRecord
{
    protected static string $resource = ActivityStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Hapus Tahapan'),
        ];
    }
}
