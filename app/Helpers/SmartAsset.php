<?php

if (!function_exists('smart_asset')) {
    function smart_asset($path)
    {
        $host = request()->getHost();

        // LOCAL SELALU HTTP
        if (in_array($host, ['localhost', '127.0.0.1'])) {
            return asset($path);
        }

        // PUBLIC (ngrok / prod)
        return secure_asset($path);
    }
}
