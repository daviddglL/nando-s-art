<?php

// Solo lo que cambia respecto a la configuración de Laravel (vendor/laravel/framework/config/app.php)
return [

    'locale' => env('APP_LOCALE', 'es'),

    // Los talleres y los sorteos caducan por fecha: a medianoche de aquí, no de UTC
    'timezone' => env('APP_TIMEZONE', 'Europe/Madrid'),

    // Proxies de confianza (Cloudflare, un balanceador…): IPs separadas por comas, o * (ver AppServiceProvider)
    'trusted_proxies' => env('TRUSTED_PROXIES'),

];
