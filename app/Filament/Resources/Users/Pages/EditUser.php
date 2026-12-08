<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected ?string $roleName = null;

    protected function mutateFormDataBeforeSave(array $data): array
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
            && (
                $roleName !== 'petugas'
                || ! $this->record->hasRole('petugas')
            )
        ) {
            abort(403, 'Admin hanya dapat mengelola akun petugas.');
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

    protected function afterSave(): void
    {
        $this->record->syncRoles([$this->roleName]);
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\DeleteAction::make()
                ->visible(fn() => UserResource::canDelete($this->record)),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
