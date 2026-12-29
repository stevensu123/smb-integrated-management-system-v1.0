<?php

namespace App\\Providers;

use App\\Services\\WhatsApp\\FonnteService;
use Illuminate\\Support\\Facades\\URL;
use Illuminate\\Support\\ServiceProvider;
use App\\Services\\WhatsApp\\WhatsAppGatewayInterface;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            WhatsAppGatewayInterface::class,
            FonnteService::class
        );
    }

    public function boot(): void
    {
        // Memuat migration domain Pusat yang sengaja dipisahkan dari migration operasional.
        $this->loadMigrationsFrom(database_path('migrations/pusat'));

        if (
            app()->environment('production') ||
            str_contains(request()->getHost(), 'ngrok')
        ) {
            URL::forceScheme('https');
        }
    }
}
