<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use Filament\View\PanelsRenderHook;

use App\Filament\Pages\Auth\Login;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\ReportStatusChart;
use App\Filament\Widgets\ActivityStageProgressChart;
use App\Filament\Widgets\LandAreaByGroupChart;

use App\Filament\Pages\Settings;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->favicon(asset('favicon.ico'))
            ->brandName('Monitoring PSR')
            ->brandLogo(asset('images/psr-logo.svg'))
            ->brandLogoHeight('2.75rem')
            ->darkMode()
            ->themeSwitcher()
            ->userMenuItems([
                Action::make('settings')
                    ->label('Pengaturan Akun')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->url(fn(): string => Settings::getUrl()),

                'logout' => fn(Action $action): Action => $action
                    ->label('Keluar')
                    ->icon('heroicon-o-arrow-left-on-rectangle'),
            ])
            ->login(Login::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn(): \Illuminate\Contracts\View\View =>
                view('filament.hooks.global-styles')
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_AFTER,
                fn(): \Illuminate\Contracts\View\View =>
                view('filament.hooks.topbar-brand')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Manajemen Akses')
                    ->collapsed(false),

                NavigationGroup::make()
                    ->label('Manajemen Petani')
                    ->collapsed(false),

                NavigationGroup::make()
                    ->label('Manajemen Program PSR')
                    ->collapsed(false),

                NavigationGroup::make()
                    ->label('Monitoring Laporan PSR')
                    ->collapsed(false),

                NavigationGroup::make()
                    ->label('Monitoring Program PSR')
                    ->collapsed(false),
            ])
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverview::class,
                ActivityStageProgressChart::class,
                ReportStatusChart::class,
                LandAreaByGroupChart::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
