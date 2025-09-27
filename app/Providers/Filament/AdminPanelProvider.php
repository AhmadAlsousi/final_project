<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Navigation\NavigationItem;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
//use Filament\SpatieLaravelTranslatablePlugin;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Filament\SpatieLaravelTranslatablePlugin;
use Livewire\Livewire;
use App\Livewire\Filament\Breezy\Components\CustomPersonalInfo;



class AdminPanelProvider extends PanelProvider
{
public function panel(Panel $panel): Panel
{
    // تسجيل مكون Livewire المخصص
    Livewire::component('custom_personal_info', \App\Livewire\Filament\Breezy\Components\CustomPersonalInfo::class);
    // إنشاء كائن BreezyCore بشكل منفصل
    $breezy = BreezyCore::make()
        ->myProfile(true)
        ->myProfileComponents([
            'personal_info' => \App\Livewire\Filament\Breezy\Components\CustomPersonalInfo::class,
        ]);

    return $panel
        ->id('admin') // ← يجب أن يكون أول شيء
        ->plugin(
            SpatieLaravelTranslatablePlugin::make()
                ->defaultLocales(['ar', 'en'])
        )
        ->plugin($breezy)
        ->default()
        ->path('/admin/login')
        ->authGuard('admin')
        ->login()

        ->colors([
            'primary' => Color::Amber,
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
        ->authMiddleware([
            Authenticate::class,
        ]);
}


    public function navigation(): array
    {
        return [
            NavigationItem::make('Dashboard')
                ->icon(fn () => '<img src="' . auth()->user()->getFirstMediaUrl('avatars') . '" class="w-6 h-6 rounded-full" alt="Avatar" />')
                ->url(route('filament.pages.dashboard')), // تأكد من وجود هذا المسار أو غيّره
        ];
    }
}
