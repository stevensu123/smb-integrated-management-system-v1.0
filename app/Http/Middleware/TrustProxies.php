<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Symfony\Component\HttpFoundation\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array|string|null
     */
//     // protected $proxies = '*'; // Mengizinkan semua proxy
//  protected $proxies = null; // Mengizinkan semua proxy
//     /**
//      * The headers that should be used to detect proxies.
//      *
//      * @var int
//      */
//     // protected $headers = Request::HEADER_X_FORWARDED_ALL;
//     protected $headers =0;

  protected $proxies = null;
    protected $headers = 0;

    public function __construct()
    {
        // HANYA percaya proxy saat bukan local
        if (!app()->environment('local')) {
            $this->proxies = '*';
            $this->headers = Request::HEADER_X_FORWARDED_ALL;
        }
    }

}
