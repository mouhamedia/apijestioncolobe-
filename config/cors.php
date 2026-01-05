<?php

return [
    // On ajoute 'login' et 'logout' pour être sûr
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    'allowed_methods' => ['*'],

    // IMPORTANT : On remplace '*' par l'URL de ton React
    'allowed_origins' => ['http://localhost:5173'], 

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // TRÈS IMPORTANT : Doit être mis à TRUE
    'supports_credentials' => true,
];