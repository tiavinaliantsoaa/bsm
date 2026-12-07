<?php

return [
    // Used only while no admin account exists, for hosts without SSH (artisan admin:create).
    // Remove both values from .env once the first login has succeeded.
    'bootstrap' => [
        'email' => env('ADMIN_BOOTSTRAP_EMAIL'),
        'password' => env('ADMIN_BOOTSTRAP_PASSWORD'),
    ],
];
