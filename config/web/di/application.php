<?php

declare(strict_types=1);

use App\Web\NotFound\NotFoundHandler;
use MaskuLabs\InertiaPsr\Middleware\Middleware as InertiaMiddleware;
use MaskuLabs\InertiaPsr\Ssr\Middleware as InertiaSsrMiddleware;
use MaskuLabs\InertiaYii\Cache\CacheControlProvider as InertiaCacheControlProvider;
use MaskuLabs\InertiaYii\Middleware\ErrorPageMiddleware;
use MaskuLabs\InertiaYii\Middleware\ValidationExceptionMiddleware as InertiaValidationExceptionMiddleware;
use Yiisoft\Csrf\CsrfTokenMiddleware;
use Yiisoft\Definitions\DynamicReference;
use Yiisoft\Definitions\Reference;
use Yiisoft\ErrorHandler\Middleware\ErrorCatcher;
use Yiisoft\HttpMiddleware\HttpCache\HttpCacheMiddleware;
use Yiisoft\Input\Http\HydratorAttributeParametersResolver;
use Yiisoft\Input\Http\RequestInputParametersResolver;
use Yiisoft\Middleware\Dispatcher\CompositeParametersResolver;
use Yiisoft\Middleware\Dispatcher\MiddlewareDispatcher;
use Yiisoft\Middleware\Dispatcher\ParametersResolverInterface;
use Yiisoft\RequestProvider\RequestCatcherMiddleware;
use Yiisoft\Router\Middleware\Router;
use Yiisoft\Session\SessionMiddleware;
use Yiisoft\Yii\Http\Application;

/** @var array $params */

return [
    Application::class => [
        '__construct()' => [
            'dispatcher' => DynamicReference::to([
                'class' => MiddlewareDispatcher::class,
                'withMiddlewares()' => [
                    [
                        ErrorCatcher::class,
                        SessionMiddleware::class,
                        CsrfTokenMiddleware::class,
                        RequestCatcherMiddleware::class,

                        [
                            'class' => HttpCacheMiddleware::class,
                            '__construct()' => [
                                'cacheControlProvider' => Reference::to(InertiaCacheControlProvider::class),
                            ],
                        ],
                        InertiaMiddleware::class,
                        InertiaSsrMiddleware::class,
                        ErrorPageMiddleware::class,
                        InertiaValidationExceptionMiddleware::class,

                        Router::class,
                    ],
                ],
            ]),
            'fallbackHandler' => Reference::to(NotFoundHandler::class),
        ],
    ],

    ParametersResolverInterface::class => [
        'class' => CompositeParametersResolver::class,
        '__construct()' => [
            Reference::to(HydratorAttributeParametersResolver::class),
            Reference::to(RequestInputParametersResolver::class),
        ],
    ],
];
