<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['en','ar'])
                ->labels(['en' => 'English', 'ar' => 'Arabic']) // Custom labels
                ->visible(insidePanels: true, outsidePanels: false) // Show only in panels
                ->flags([
                    'ar' => asset('flags/sy.png'),
                    'en' => asset('flags/us.webp'),
                ])
                ->circular();
        });
    }
}
