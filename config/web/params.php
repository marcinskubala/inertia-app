<?php

declare(strict_types=1);

use App\Environment;

return [
    'maskulabs/inertia-yii' => [
        'gateway' => [
            'enabled' => false,
            'devMode' => !Environment::isProd(),
            // In Docker development, use http://vite:5173 instead of http://localhost:5173.
            'url' => Environment::isProd()
                ? 'http://localhost:13714'
                : 'http://localhost:5173',
        ],
    ],
];
