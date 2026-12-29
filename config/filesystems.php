<?php

// La web no guarda ficheros: sin esto Laravel abriría la ruta /storage/{path} para servir storage/app/private
return [

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
        ],
    ],

];
