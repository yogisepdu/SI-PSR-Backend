<?php

namespace App\Filament\Resources\ActivityBudgets\Pages;

use App\Filament\Resources\ActivityBudgets\ActivityBudgetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditActivityBudget extends EditRecord
{
    protected static string $resource = ActivityBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Hapus Anggaran'),
        ];
    }
}
