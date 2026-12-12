<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected ?string $roleName = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        abort_unless(
            auth()->user()?->hasRole('super_admin'),
            403
        );

        $roleName = $data['role_name'] ?? null;

        if (! in_array($roleName, ['super_admin', 'admin'], true)) {
            throw ValidationException::withMessages([
                'role_name' => 'Role akun tidak valid.',
            ]);
        }

        $this->roleName = $roleName;

        unset($data['role_name'], $data['password_confirmation']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->assignRole($this->roleName);
    }

    protected function getRedirectUrl(): string
    {
        return UserResource::getUrl('index');
    }
}
