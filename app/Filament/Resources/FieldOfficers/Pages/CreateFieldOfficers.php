<?php

namespace App\Filament\Resources\FieldOfficers\Pages;

use App\Filament\Resources\FieldOfficers\FieldOfficerResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateFieldOfficer extends CreateRecord
{
    protected static string $resource = FieldOfficerResource::class;

    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();

        abort_unless(
            auth()->user()?->hasAnyRole(['super_admin', 'admin']),
            403
        );
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Role tidak boleh ditentukan melalui input form.
        unset(
            $data['role_name'],
            $data['password_confirmation']
        );

        return $data;
    }

    protected function afterCreate(): void
    {
        DB::transaction(function () {
            $this->record->syncRoles(['petugas']);
        });
    }

    protected function getRedirectUrl(): string
    {
        return FieldOfficerResource::getUrl('index');
    }
}
