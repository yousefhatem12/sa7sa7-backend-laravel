<?php

namespace App\Providers\Filament;

use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        // Injected after Filament's core styles/theme so the sa7sa7 overrides win.
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): HtmlString => new HtmlString(view('filament.admin.theme')->render()),
        );
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('صحصح')
            ->brandLogo(asset('images/sa7sa7-logo-compact.svg'))
            ->darkModeBrandLogo(asset('images/sa7sa7-logo-compact.svg'))
            ->brandLogoHeight('2.5rem')
            ->defaultThemeMode(ThemeMode::Dark)
            ->darkMode(isForced: true)
            ->colors([
                // Warm gold/amber brand accents.
                'primary' => [
                    50 => '251, 246, 236',
                    100 => '254, 235, 200',
                    200 => '253, 214, 145',
                    300 => '240, 184, 96',
                    400 => '232, 211, 162', // light gold — dark-mode text/accents
                    500 => '197, 164, 109', // brand gold — dark-mode button fills
                    600 => '181, 148, 92',
                    700 => '154, 121, 66',
                    800 => '126, 98, 53',
                    900 => '99, 77, 42',
                    950 => '61, 47, 27',
                ],
                // Deep navy/slate surfaces.
                'gray' => [
                    50 => '238, 241, 248',
                    100 => '226, 232, 243',
                    200 => '203, 213, 225',
                    300 => '180, 197, 222',
                    400 => '159, 173, 199', // muted text
                    500 => '120, 137, 168',
                    600 => '93, 110, 142',
                    700 => '51, 65, 85',
                    800 => '19, 28, 49',  // #131c31
                    900 => '15, 23, 42',  // #0f172a
                    950 => '11, 17, 32',  // #0b1120
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
