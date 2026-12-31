<?php

namespace App\Providers;

use App\Galeria\Catalogo;
use App\Galeria\Contenido;
use App\Galeria\Menu;
use App\Galeria\Pagina;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Las obras se leen del fichero una sola vez por petición
        $this->app->singleton(Catalogo::class, fn () => new Catalogo(Contenido::ruta('obras')));
    }

    public function boot(): void
    {
        // La cabecera y el pie de todas las páginas: el menú y los datos de contacto salen de resources/contenido/paginas.php
        View::composer('layouts.app', fn ($vista) => $vista->with('menu', Menu::enlaces()));
        View::composer('components.footer', fn ($vista) => $vista->with([
            'menu' => array_slice(Menu::enlaces(), 1), // sin «Inicio»
            'contacto' => Pagina::leer(Pagina::CONTACTO),
        ]));

        // Formularios (contacto, sorteo y clases): 3 envíos por minuto y 10 por hora desde la misma IP, cada uno por su lado
        RateLimiter::for('contacto', fn (Request $request) => [
            Limit::perMinute(3)->by($request->path().$request->ip()),
            Limit::perHour(10)->by($request->path().$request->ip()),
        ]);

        // API: 60 peticiones por minuto por IP
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));

        // Detrás de un proxy: sin esto, HTTPS no se detecta (ni HSTS ni URLs con https) y la IP es la del proxy
        if ($proxies = config('app.trusted_proxies')) {
            TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', (string) $proxies)));
        }
    }
}
