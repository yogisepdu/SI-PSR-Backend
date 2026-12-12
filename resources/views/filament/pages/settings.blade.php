<x-filament-panels::page>
    <div class="psr-settings">

        {{-- Header Settings --}}
        <div class="psr-settings-header">
            <div class="psr-settings-header-content">
                <div class="psr-settings-header-icon">
                    <x-filament::icon class="h-8 w-8" icon="heroicon-o-cog-6-tooth" />
                </div>

                <div>
                    <h1>Pengaturan Akun</h1>
                    <p>
                        Kelola informasi profil, keamanan, dan preferensi
                        aplikasi Monitoring PSR.
                    </p>
                </div>
            </div>

            <div class="psr-settings-header-decoration">
                <x-filament::icon class="h-28 w-28" icon="heroicon-o-adjustments-horizontal" />
            </div>
        </div>

        {{-- Main Settings Layout --}}
        <div class="psr-settings-layout">

            {{-- Sidebar Settings --}}
            <aside class="psr-settings-sidebar">

                {{-- Account Summary --}}
                <div class="psr-settings-account">
                    <div class="psr-settings-avatar">
                        {{ $this->getInitials() }}
                    </div>

                    <div class="psr-settings-account-info">
                        <h3>{{ auth()->user()->name }}</h3>
                        <p>{{ auth()->user()->email }}</p>

                        <span class="psr-settings-account-status">
                            <span></span>
                            Akun Aktif
                        </span>
                    </div>
                </div>

                <div class="psr-settings-divider"></div>

                <span class="psr-settings-nav-heading">
                    PENGATURAN AKUN
                </span>

                <button @class([
                    'psr-settings-nav-item',
                    'active' => $activeTab === 'profile',
                ]) type="button" wire:click="switchTab('profile')">
                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-user-circle" />

                    <span>
                        <strong>Profil</strong>
                        <small>Informasi akun Anda</small>
                    </span>

                    @if ($activeTab === 'profile')
                        <x-filament::icon class="psr-settings-nav-arrow" icon="heroicon-m-chevron-right" />
                    @endif
                </button>

                <button @class([
                    'psr-settings-nav-item',
                    'active' => $activeTab === 'security',
                ]) type="button" wire:click="switchTab('security')">
                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-shield-check" />

                    <span>
                        <strong>Keamanan</strong>
                        <small>Password dan keamanan akun</small>
                    </span>

                    @if ($activeTab === 'security')
                        <x-filament::icon class="psr-settings-nav-arrow" icon="heroicon-m-chevron-right" />
                    @endif
                </button>

                <div class="psr-settings-divider"></div>

                <span class="psr-settings-nav-heading">
                    PREFERENSI
                </span>

                <button @class([
                    'psr-settings-nav-item',
                    'active' => $activeTab === 'appearance',
                ]) type="button" wire:click="switchTab('appearance')">
                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-swatch" />

                    <span>
                        <strong>Tampilan</strong>
                        <small>Tema aplikasi</small>
                    </span>

                    @if ($activeTab === 'appearance')
                        <x-filament::icon class="psr-settings-nav-arrow" icon="heroicon-m-chevron-right" />
                    @endif
                </button>

                <div class="psr-settings-sidebar-footer">
                    <x-filament::icon class="h-4 w-4" icon="heroicon-o-shield-check" />
                    Monitoring PSR
                </div>
            </aside>

            {{-- Content --}}
            <main class="psr-settings-content">

                {{-- PROFILE TAB --}}
                @if ($activeTab === 'profile')
                    <div class="psr-settings-section-heading">
                        <div>
                            <h2>Informasi Profil</h2>
                            <p>
                                Perbarui informasi identitas akun Anda.
                            </p>
                        </div>

                        <span class="psr-settings-section-icon">
                            <x-filament::icon class="h-6 w-6" icon="heroicon-o-user" />
                        </span>
                    </div>

                    <form wire:submit="saveProfile">
                        <div class="psr-settings-profile-card">

                            <div class="psr-settings-profile-banner">
                                <div class="psr-settings-avatar psr-settings-avatar-large">
                                    {{ $this->getInitials() }}
                                </div>

                                <div>
                                    <h3>{{ auth()->user()->name }}</h3>
                                    <p>{{ auth()->user()->email }}</p>
                                    <span>Pengguna Monitoring PSR</span>
                                </div>
                            </div>

                            <div class="psr-settings-form-grid">

                                <div class="psr-settings-field full">
                                    <label for="profile-name">
                                        Nama Lengkap
                                        <span>*</span>
                                    </label>

                                    <input autocomplete="name" id="profile-name" placeholder="Masukkan nama lengkap"
                                        type="text" wire:model="name">

                                    @error('name')
                                        <small class="psr-settings-error">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <div class="psr-settings-field full">
                                    <label for="profile-email">
                                        Alamat Email
                                        <span>*</span>
                                    </label>

                                    <input autocomplete="email" id="profile-email" placeholder="Masukkan alamat email"
                                        type="email" wire:model="email">

                                    @error('email')
                                        <small class="psr-settings-error">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <div class="psr-settings-field full">
                                    <label>Peran Akun</label>

                                    <div class="psr-settings-readonly">
                                        <x-filament::icon class="h-5 w-5" icon="heroicon-o-shield-check" />

                                        {{ auth()->user()->getRoleNames()->implode(', ') ?: 'Pengguna' }}
                                    </div>

                                    <small>
                                        Peran akun dikelola oleh administrator
                                        melalui Manajemen Akun.
                                    </small>
                                </div>

                            </div>

                            <div class="psr-settings-form-footer">
                                <button class="psr-settings-primary-button" type="submit" wire:loading.attr="disabled"
                                    wire:target="saveProfile">
                                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-check" />

                                    <span wire:loading.remove wire:target="saveProfile">
                                        Simpan Perubahan
                                    </span>

                                    <span wire:loading wire:target="saveProfile">
                                        Menyimpan...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- SECURITY TAB --}}
                @elseif ($activeTab === 'security')
                    <div class="psr-settings-section-heading">
                        <div>
                            <h2>Keamanan Akun</h2>
                            <p>
                                Lindungi akun dengan password yang kuat.
                            </p>
                        </div>

                        <span class="psr-settings-section-icon">
                            <x-filament::icon class="h-6 w-6" icon="heroicon-o-shield-check" />
                        </span>
                    </div>

                    <div class="psr-settings-security-notice">
                        <x-filament::icon class="h-6 w-6" icon="heroicon-o-information-circle" />

                        <div>
                            <strong>Perlindungan Akun</strong>
                            <p>
                                Masukkan password lama untuk memverifikasi
                                identitas sebelum mengganti password.
                            </p>
                        </div>
                    </div>

                    <form wire:submit="savePassword">
                        <div class="psr-settings-profile-card">

                            <div class="psr-settings-form-grid">

                                <div class="psr-settings-field full">
                                    <label for="current-password">
                                        Password Saat Ini
                                        <span>*</span>
                                    </label>

                                    <input autocomplete="current-password" id="current-password"
                                        placeholder="Masukkan password saat ini" type="password"
                                        wire:model="current_password">

                                    @error('current_password')
                                        <small class="psr-settings-error">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <div class="psr-settings-field full">
                                    <label for="new-password">
                                        Password Baru
                                        <span>*</span>
                                    </label>

                                    <input autocomplete="new-password" id="new-password"
                                        placeholder="Masukkan password baru" type="password" wire:model="password">

                                    <small>
                                        Minimal 8 karakter.
                                    </small>

                                    @error('password')
                                        <small class="psr-settings-error">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <div class="psr-settings-field full">
                                    <label for="password-confirmation">
                                        Konfirmasi Password Baru
                                        <span>*</span>
                                    </label>

                                    <input autocomplete="new-password" id="password-confirmation"
                                        placeholder="Ulangi password baru" type="password"
                                        wire:model="password_confirmation">
                                </div>

                            </div>

                            <div class="psr-settings-form-footer">
                                <button class="psr-settings-primary-button" type="submit"
                                    wire:loading.attr="disabled" wire:target="savePassword">
                                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-lock-closed" />

                                    <span wire:loading.remove wire:target="savePassword">
                                        Perbarui Password
                                    </span>

                                    <span wire:loading wire:target="savePassword">
                                        Memproses...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- APPEARANCE TAB --}}
                @elseif ($activeTab === 'appearance')
                    <div class="psr-settings-section-heading">
                        <div>
                            <h2>Preferensi Tampilan</h2>
                            <p>
                                Sesuaikan tampilan aplikasi sesuai kenyamanan Anda.
                            </p>
                        </div>

                        <span class="psr-settings-section-icon">
                            <x-filament::icon class="h-6 w-6" icon="heroicon-o-swatch" />
                        </span>
                    </div>

                    <div class="psr-settings-profile-card">

                        <div class="psr-settings-appearance-intro">
                            <h3>Tema Aplikasi</h3>
                            <p>
                                Monitoring PSR mendukung beberapa pilihan
                                tampilan agar nyaman digunakan.
                            </p>
                        </div>

                        <div class="psr-settings-theme-grid">

                            <div class="psr-settings-theme-card">
                                <div class="psr-theme-preview theme-light">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>

                                <div class="psr-settings-theme-info">
                                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-sun" />
                                    <strong>Mode Terang</strong>
                                </div>
                                <small>Tampilan cerah dan bersih.</small>
                            </div>

                            <div class="psr-settings-theme-card">
                                <div class="psr-theme-preview theme-dark">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>

                                <div class="psr-settings-theme-info">
                                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-moon" />
                                    <strong>Mode Gelap</strong>
                                </div>
                                <small>Tampilan gelap yang nyaman.</small>
                            </div>

                            <div class="psr-settings-theme-card">
                                <div class="psr-theme-preview theme-system">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>

                                <div class="psr-settings-theme-info">
                                    <x-filament::icon class="h-5 w-5" icon="heroicon-o-computer-desktop" />
                                    <strong>Ikuti Sistem</strong>
                                </div>
                                <small>Mengikuti pengaturan perangkat.</small>
                            </div>

                        </div>

                        <div class="psr-settings-security-notice">
                            <x-filament::icon class="h-6 w-6" icon="heroicon-o-information-circle" />

                            <div>
                                <strong>Pengaturan Tema</strong>
                                <p>
                                    Untuk mengganti tema, buka menu akun
                                    di pojok kanan atas, kemudian pilih
                                    pengaturan tema yang tersedia.
                                </p>
                            </div>
                        </div>

                    </div>
                @endif

            </main>
        </div>
    </div>
</x-filament-panels::page>
