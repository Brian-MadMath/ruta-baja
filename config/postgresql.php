<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application PostgreSQL baseline (OQ-01 / D23)
    |--------------------------------------------------------------------------
    |
    | Target major version for new deployments. PostgreSQL 15 remains the
    | documented minimum capability floor for NULLS NOT DISTINCT (VER-13);
    | it is not the selected project baseline.
    |
    */

    'target_major_version' => 18,

    'minimum_capability_major_version' => 15,

    'extensions' => [
        'postgis',
        'vector',
        'unaccent',
    ],

];
