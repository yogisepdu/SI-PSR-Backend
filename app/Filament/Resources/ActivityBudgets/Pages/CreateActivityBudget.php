<?php

namespace App\Filament\Resources\ActivityBudgets\Pages;

use App\Filament\Resources\ActivityBudgets\ActivityBudgetResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActivityBudget extends CreateRecord
{
    protected static string $resource = ActivityBudgetResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
