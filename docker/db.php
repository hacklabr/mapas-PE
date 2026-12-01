<?php

return [
    'db.host'           => env('DB_HOST', 'db'),
    'db.dbname'         => env('DB_NAME', 'mapas'),
    'db.user'           => env('DB_USER', 'mapas'),
    'db.password'       => env('DB_PASS', 'mapas'),
    'db.server_version' => env('DB_VERSION', 14),
    // sslmode: disable, allow, prefer, require. Use "prefer" quando não há certificados cliente (evita erro de permissão em /root/.postgresql/)
    'db.sslmode'        => env('DB_SSLMODE', 'prefer'),
];
