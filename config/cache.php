<?php

// La web no tiene base de datos: la caché (frase del día, límites de peticiones) va en ficheros de storage/
return [

    'default' => env('CACHE_STORE', 'file'),

];
