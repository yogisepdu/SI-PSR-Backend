<?php

namespace App\Filament\Resources\FarmerGroups\Pages;

use App\Filament\Resources\FarmerGroups\FarmerGroupResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFarmerGroup extends CreateRecord
{
    protected static string $resource = FarmerGroupResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
