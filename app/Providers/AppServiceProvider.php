<?php

namespace App\Providers;

use App\Support\Bedrijfsgegevens;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Bedrijfsgegevens::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Contactgegevens en openingstijden in elke view als $bedrijf (leest pas uit de database bij gebruik)
        View::share('bedrijf', $this->app->make(Bedrijfsgegevens::class));

        // Stem op Stan popup: één keer per bezoek (sessie) tonen, t/m 20 oktober 2026.
        // Met ?stempopup in de url verschijnt hij altijd (om te testen).
        View::composer('layouts.stem-popup', function ($view) {
            $tonen = request()->has('stempopup')
                || (now()->isBefore(Carbon::parse('2026-10-21', 'Europe/Amsterdam')) && ! session()->has('stem_popup_getoond'));

            if ($tonen) {
                session()->put('stem_popup_getoond', true);
            }

            $view->with('toonStemPopup', $tonen);
        });
    }
}
