<?php

namespace App\Providers;

use App\Services\WhatsApp\FonnteService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use App\Services\WhatsApp\WhatsAppGatewayInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
           $this->app->bind(
        WhatsAppGatewayInterface::class,
        FonnteService::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(): void
    // {
    //  if (app()->environment('local') || app()->environment('staging')) {
    //     URL::forceScheme('https');
    // }

    // }
    public function boot(): void
{
    if (
        app()->environment('production') ||
        str_contains(request()->getHost(), 'ngrok')
    ) {
        URL::forceScheme('https');
    }
}

}
