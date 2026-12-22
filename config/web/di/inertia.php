<?php

declare(strict_types=1);

use App\Environment;
use MaskuLabs\InertiaYii\Assets\ViteAsset;

return [
    ViteAsset::class => [
        'class' => ViteAsset::class,
        '$devMode' => !Environment::isProd(),
    ],
];
