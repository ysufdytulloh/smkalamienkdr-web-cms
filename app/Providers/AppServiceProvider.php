<?php

namespace App\Providers;

use App\Models\Registrant;
use App\Observers\RegistrantObserver;
use Illuminate\Support\ServiceProvider;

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
        Registrant::observe(RegistrantObserver::class);
    }
}
