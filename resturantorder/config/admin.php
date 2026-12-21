<?php

return [
    'restaurant_name' => env('RESTAURANT_NAME', 'Sarab'),
    'branch_name' => env('RESTAURANT_BRANCH', 'Main Branch'),
    'bootstrap_admin' => [
        'name' => env('ADMIN_NAME'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
