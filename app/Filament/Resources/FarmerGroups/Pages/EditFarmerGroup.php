<?php

namespace App\Filament\Resources\FarmerGroups\Pages;

use App\Filament\Resources\FarmerGroups\FarmerGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFarmerGroup extends EditRecord
{
    protected static string $resource = FarmerGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(
                    fn(): bool =>
                    ! $this->getRecord()->farmers()->exists()
                ),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
