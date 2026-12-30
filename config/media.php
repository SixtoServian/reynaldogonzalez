<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Límites de media local
    |--------------------------------------------------------------------------
    |
    | Los backgrounds del hero son la única imagen de alta calidad; los logos,
    | fotos de contacto, banners y el CV usan límites más chicos. Los archivos
    | se re-encoden a WebP antes de guardarse.
    |
    */

    'webp_quality' => 82,

    'images' => [
        'hero_background' => [
            'max_kb' => 5120,
            'output_max_dimension' => 2400,
        ],
        'logo' => [
            'max_kb' => 2048,
            'output_max_dimension' => 1600,
        ],
        'contact_photo' => [
            'max_kb' => 2048,
            'output_max_dimension' => 1800,
        ],
        'ad_banner' => [
            'max_kb' => 2048,
            'output_max_dimension' => 1600,
        ],
    ],

    'validation_max_dimension' => 6000,

    'cv' => [
        'max_kb' => 10240,
    ],
];
