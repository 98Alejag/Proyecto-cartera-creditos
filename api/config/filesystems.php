<?php

// La aplicación no publica archivos. Sin "serve", Laravel no crea rutas /storage.
return [
    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'serve' => false,
        ],
    ],
];
