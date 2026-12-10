<?php

/**
 * Permission package integration boundary (S0-T04).
 *
 * Spatie Laravel Permission is installed by S1-T02. Only the dedicated
 * Redis cache store binding is prepared here.
 */

return [

    'cache' => [

        'store' => env('PERMISSION_CACHE_STORE', 'permission'),

    ],

];
