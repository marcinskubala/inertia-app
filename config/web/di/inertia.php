<?php

declare(strict_types=1);

use App\Environment;
use MaskuLabs\InertiaYii\Assets\ViteAsset;
use MaskuLabs\InertiaYii\Middleware\ErrorPageMiddleware;
use Yiisoft\Http\Status;

return [
    ErrorPageMiddleware::class => [
        '__construct()' => [
            'component' => 'error',
            'statuses' => Environment::isProd()
                ? [
                    Status::FORBIDDEN,
                    Status::NOT_FOUND,
                    Status::INTERNAL_SERVER_ERROR,
                    Status::SERVICE_UNAVAILABLE,
                ]
                : [Status::NOT_FOUND],
        ],
    ],
    ViteAsset::class => [
        'class' => ViteAsset::class,
        '$devMode' => !Environment::isProd(),
    ],
];
