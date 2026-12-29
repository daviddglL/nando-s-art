<?php

use Illuminate\Support\Str;

// La sesión (solo la usa el formulario de contacto) va en ficheros de storage/, sin base de datos
return [

    'driver' => env('SESSION_DRIVER', 'file'),

    // Con el nombre por defecto de Laravel la cookie llevaría el apóstrofo de «Nando's Art»
    'cookie' => env('SESSION_COOKIE', Str::slug((string) env('APP_NAME', 'laravel'), '_').'_session'),

];
