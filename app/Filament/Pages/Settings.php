<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class Settings extends Page
{
    protected static ?string $slug = 'settings';

    protected static ?string $title = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament.pages.settings';

    public string $activeTab = 'profile';

    public string $name = '';

    public string $email = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = Auth::user();

        abort_unless($user, 403);

        $this->name = $user->name;
        $this->email = $user->email;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function switchTab(string $tab): void
    {
        abort_unless(
            in_array($tab, ['profile', 'security', 'appearance'], true),
            404
        );

        $this->activeTab = $tab;
    }

    public function getInitials(): string
    {
        $name = trim(Auth::user()->name ?? '');

        if ($name === '') {
            return 'PS';
        }

        return collect(explode(' ', $name))
            ->filter()
            ->take(2)
            ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }

    public function saveProfile(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->getKey()),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan akun lain.',
        ]);

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ])->save();

        Notification::make()
            ->success()
            ->title('Profil berhasil diperbarui')
            ->body('Informasi akun Anda berhasil disimpan.')
            ->send();
    }

    public function savePassword(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $this->reset([
            'current_password',
            'password',
            'password_confirmation',
        ]);

        Notification::make()
            ->success()
            ->title('Password berhasil diperbarui')
            ->body('Password akun Anda telah berhasil diganti.')
            ->send();

        $this->activeTab = 'security';
    }
}
