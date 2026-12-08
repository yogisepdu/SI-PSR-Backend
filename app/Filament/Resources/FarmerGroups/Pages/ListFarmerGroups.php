<?php

namespace App\Filament\Resources\FarmerGroups\Pages;

use App\Filament\Resources\FarmerGroups\FarmerGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFarmerGroups extends ListRecords
{
    protected static string $resource = FarmerGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Kelompok Tani'),
        ];
    }
}
