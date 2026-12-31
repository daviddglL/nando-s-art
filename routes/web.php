<?php

use App\Galeria\Pagina;
use App\Http\Controllers\ClasesController;
use App\Http\Controllers\FraseController;
use App\Http\Controllers\GaleriaController;
use App\Http\Controllers\MensajeContactoController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\PortadaController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SorteoController;
use Illuminate\Support\Facades\Route;

// La web es solo de lectura: las obras y los textos están en resources/contenido/ (sin base de datos ni usuarios)

// Portada, con las obras destacadas y los talleres
Route::get('/', PortadaController::class)->name('landing');

// Galería con filtros por técnica, tema y texto; la página pide las obras a /api/obras (routes/api.php)
Route::get('/galeria', [GaleriaController::class, 'index'])->name('galeria');

// Ficha de cada obra, con URL para compartir
Route::get('/obras/{slug}', ObraController::class)->name('obras.show');

// Inscripción a las clases y sorteo mensual de una obra: sus formularios mandan un email al artista
Route::get('/clases', [ClasesController::class, 'mostrar'])->name('clases');
Route::post('/clases', [ClasesController::class, 'inscribirse'])->middleware('throttle:contacto')->name('clases.inscribirse');
Route::get('/sorteo', [SorteoController::class, 'mostrar'])->name('sorteo');
Route::post('/sorteo', [SorteoController::class, 'participar'])->middleware('throttle:contacto')->name('sorteo.participar');

// Una dirección por cada página de resources/contenido/paginas.php (/sobre-mi, /contacto…), llamada paginas.{slug}.
// Al añadir una página en el servidor hay que volver a ejecutar `php artisan optimize` (lo hace deploy.sh)
foreach (Pagina::todas() as $pagina) {
    Route::get('/'.$pagina->slug, PaginaController::class)->defaults('pagina', $pagina->slug)->name($pagina->nombreRuta());
}

// Formulario de contacto: manda un email al artista
Route::post('/contacto', MensajeContactoController::class)
    ->middleware('throttle:contacto')
    ->name('contacto.enviar');

// El sitemap y robots.txt cambian solo al desplegar: los navegadores y buscadores pueden guardarlos una hora
Route::middleware('cache.headers:public;max_age=3600;etag')->group(function () {
    Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
});

// Frase del día (proxy para evitar CORS), en un controlador para que `route:cache` funcione
Route::get('/frase-proxy', FraseController::class)->middleware('throttle:60,1');
