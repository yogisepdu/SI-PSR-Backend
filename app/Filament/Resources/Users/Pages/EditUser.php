<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected ?string $roleName = null;

    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();

        abort_unless(
            UserResource::canEdit($this->record),
            403
        );
    }

    protected function mutateFormDataBeforeSave(array $data): array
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

        // Jangan sampai Super Admin terakhir kehilangan role.
        if (
            $this->record->hasRole('super_admin')
            && $roleName !== 'super_admin'
            && \App\Models\User::role('super_admin')->count() <= 1
        ) {
            throw ValidationException::withMessages([
                'role_name' => 'Super Admin terakhir tidak dapat diubah rolenya.',
            ]);
        }

        $this->roleName = $roleName;

        unset($data['role_name'], $data['password_confirmation']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->syncRoles([$this->roleName]);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(
                    fn(): bool =>
                    UserResource::canDelete($this->record)
                ),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return UserResource::getUrl('index');
    }
}
