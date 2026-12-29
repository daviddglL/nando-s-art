<?php

// Solo lo que cambia respecto a la configuración de Laravel (vendor/laravel/framework/config/app.php)
return [

    'locale' => env('APP_LOCALE', 'es'),

    // Proxies de confianza (Cloudflare, un balanceador…): IPs separadas por comas, o * (ver AppServiceProvider)
    'trusted_proxies' => env('TRUSTED_PROXIES'),

];
