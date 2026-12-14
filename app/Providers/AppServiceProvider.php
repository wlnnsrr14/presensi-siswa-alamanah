<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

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
        // Batasi masa aktif cookie "Ingat Saya" (Remember Me) maksimal 3 hari (4.320 menit)
        Auth::setRememberDuration(60 * 24 * 3);
    }
}
