<?php

use App\Http\Middleware\CabecerasSeguridad;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Solo se atiende al dominio de APP_URL (con o sin www): con otro Host, los enlaces de la página, el sitemap
        // y robots.txt apuntarían al dominio que diga quien hace la petición. Sin APP_URL de verdad no se limita nada
        $middleware->trustHosts(at: function (): array {
            $dominio = preg_replace('/^www\./', '', (string) parse_url((string) config('app.url'), PHP_URL_HOST));

            return in_array($dominio, ['', 'localhost', '127.0.0.1'], true) ? [] : ['^(.+\.)?'.preg_quote($dominio).'$'];
        }, subdomains: false);

        // CSP, X-Frame-Options, Referrer-Policy, HSTS… en todas las respuestas
        $middleware->append(CabecerasSeguridad::class);

        // Límite de peticiones en toda la API (el limitador 'api' está en AppServiceProvider)
        $middleware->throttleApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
