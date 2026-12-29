<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WablasService
{

    public function deviceInfo()
    {
        return Http::timeout(30)
            ->get(config('services.wablas.base_url') . '/device/info', [
                'token' => config('services.wablas.token'),
            ])
            ->json();
    }
    public function scanDevice()
    {
        return Http::withHeaders([
            'Authorization' => config('services.wablas.token'),
            'Accept' => 'application/json',
        ])
            ->timeout(30)
            ->get(config('services.wablas.base_url') . '/device/scan')
            ->json();
    }
}
