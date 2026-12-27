<?php

return [
    'trial_months' => 3,
    'monthly_price' => 15,
    'currency' => 'USD',

    'plans' => [
        1 => [
            'name' => 'Monthly',
            'months' => 1,
            'price' => 15,
        ],
        3 => [
            'name' => 'Quarterly',
            'months' => 3,
            'price' => 40,
        ],
        6 => [
            'name' => 'Semiannual',
            'months' => 6,
            'price' => 70,
        ],
        12 => [
            'name' => 'Annual',
            'months' => 12,
            'price' => 120,
        ],
    ],

    'max_section_images' => 5,

    'templates' => ['luxury' => 'Luxury Hotel', 'modern' => 'Modern Hotel', 'elegant' => 'Elegant Restaurant', 'traditional' => 'Traditional Restaurant'],

    'themes' => [
        'forest',
        'sand',
        'ocean',
        'orange',
        'midnight',
    ],
];
