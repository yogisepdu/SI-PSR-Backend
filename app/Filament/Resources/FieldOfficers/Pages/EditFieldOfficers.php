<?php

namespace App\Filament\Resources\FieldOfficers\Pages;

use App\Filament\Resources\FieldOfficers\FieldOfficerResource;
use Filament\Resources\Pages\EditRecord;

class EditFieldOfficer extends EditRecord
{
    protected static string $resource = FieldOfficerResource::class;

    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();

        abort_unless(
            FieldOfficerResource::canEdit($this->record),
            403
        );
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Role Petugas tidak dapat diubah melalui form ini.
        unset(
            $data['role_name'],
            $data['password_confirmation']
        );

        return $data;
    }

    protected function getHeaderActions(): array
    {
        // Tidak menyediakan DeleteAction untuk menjaga histori.
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return FieldOfficerResource::getUrl('index');
    }
}
