<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected ?string $roleName = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();

        $roleName = $data['role_name'] ?? null;

        if (! in_array($roleName, ['admin', 'petugas'], true)) {
            throw ValidationException::withMessages([
                'role_name' => 'Role yang dipilih tidak diizinkan.',
            ]);
        }

        if (
            $user->hasRole('admin')
            && $roleName !== 'petugas'
        ) {
            abort(403, 'Admin hanya dapat membuat akun petugas.');
        }

        if (! $user->hasAnyRole(['super_admin', 'admin'])) {
            abort(403);
        }

        if (! Auth::user()?->hasRole('super_admin')) {
            abort(403, 'Anda tidak memiliki izin mengelola akun.');
        }

        $this->roleName = $roleName;

        unset($data['role_name']);
        unset($data['password_confirmation']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->assignRole($this->roleName);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
