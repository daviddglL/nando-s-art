<?php

use App\Http\Controllers\GaleriaController;
use Illuminate\Support\Facades\Route;

// Todas las rutas de este fichero tienen el límite 'api' (AppServiceProvider)

// Solo lectura: la galería pide aquí las obras filtradas (/api/obras?estilo=oleo&categoria=retrato&q=gato).
// Las obras solo cambian al desplegar, así que el navegador puede reutilizar la respuesta cinco minutos
Route::get('obras', [GaleriaController::class, 'api'])
    ->middleware('cache.headers:public;max_age=300;etag')
    ->name('api.obras');
