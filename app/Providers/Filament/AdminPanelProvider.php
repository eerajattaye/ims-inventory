<?php

namespace App\Providers\Filament;

use Filament\FontProviders\GoogleFontProvider;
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

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->colors([
                'primary' => Color::Blue,
                'purple' => Color::Purple[500]
            ])
            // ->topNavigation()
            ->brandLogo(fn() => asset('assets/logo.png'))
            ->brandLogoHeight('4rem')
            ->sidebarWidth('17rem')
            ->maxContentWidth('full')
            ->font('Inter', provider: GoogleFontProvider::class)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->resources([
                config('filament-logger.activity_resource'),
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Asset Management'),
                NavigationGroup::make()
                    ->label('Software & Licenses'),
                NavigationGroup::make()
                    ->label('Operation'),
                NavigationGroup::make()
                    ->label('Inventory Management'),
                NavigationGroup::make()
                    ->label('Reports'),
                NavigationGroup::make()
                    ->label('System'),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])->databaseNotifications()
            ->databaseNotificationsPolling('15s')
            ->unsavedChangesAlerts()
            ->plugins([
                \Bjanczak\FilamentFlexFields\FilamentFlexFieldsPlugin::make(),
                \AzGasim\FilamentUnsavedChangesModal\FilamentUnsavedChangesModalPlugin::make(),
                \DiogoGPinto\AuthUIEnhancer\AuthUIEnhancerPlugin::make()
                    ->showEmptyPanelOnMobile(false)
                    ->formPanelPosition('right')
                    ->formPanelWidth('40%')
                    ->emptyPanelBackgroundImageOpacity('90%')
                    ->emptyPanelBackgroundImageUrl('https://images.pexels.com/photos/466685/pexels-photo-466685.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2'),
                \Filament\Sentinel\SentinelPlugin::make()
                    ->brand('Acme')                 // defaults to the panel/app name
                    ->messagePrefix('ACM')           // ACM-500-087
                    ->windowPosition('bottom-right')  // or ->fullPage() for a full-page 500
                    ->email('help@acme.test')        // "Contact support" mailto:
                    ->homeUrl('/admin'),
            ]);
    }
}
