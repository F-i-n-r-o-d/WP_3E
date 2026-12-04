<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // české názvy dnů a měsíců (translatedFormat, diffForHumans)
        Carbon::setLocale(config('app.locale'));
    }
}
