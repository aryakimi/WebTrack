<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // --- TAMBAHAN UNTUK ADMIN ---
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        // --- TAMBAHAN UNTUK TEAM MEMBER ---
        'member' => [
            'driver' => 'session',
            'provider' => 'team_members',
        ],

        // --- TAMBAHAN UNTUK CLIENT (BARU) ---
        'client' => [
            'driver' => 'session',
            'provider' => 'clients',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // --- TAMBAHAN UNTUK ADMIN ---
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],

        // --- TAMBAHAN UNTUK TEAM MEMBER ---
        'team_members' => [
            'driver' => 'eloquent',
            'model' => App\Models\TeamMember::class,
        ],

        // --- TAMBAHAN UNTUK CLIENT (BARU) ---
        'clients' => [
            'driver' => 'eloquent',
            'model' => App\Models\Client::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];