<?php

namespace App\Filament\Resources\Lands\Pages;

use App\Filament\Resources\Lands\LandResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLand extends CreateRecord
{
    protected static string $resource = LandResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
