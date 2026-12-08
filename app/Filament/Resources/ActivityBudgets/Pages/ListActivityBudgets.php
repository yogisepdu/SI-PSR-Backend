<?php

namespace App\Filament\Resources\ActivityBudgets\Pages;

use App\Filament\Resources\ActivityBudgets\ActivityBudgetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivityBudgets extends ListRecords
{
    protected static string $resource = ActivityBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Anggaran'),
        ];
    }
}
