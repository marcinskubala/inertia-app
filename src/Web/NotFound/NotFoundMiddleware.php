<?php

declare(strict_types=1);

namespace App\Web\NotFound;

use MaskuLabs\InertiaPsr\InertiaInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Http\Status;
use Yiisoft\Router\CurrentRoute;
use Yiisoft\Router\UrlGeneratorInterface;

final readonly class NotFoundMiddleware implements MiddlewareInterface
{
    public function __construct(
        private InertiaInterface $inertia,
        private UrlGeneratorInterface $urlGenerator,
        private CurrentRoute $currentRoute,
    ) {}

    /**
     * @inheritDoc
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        return $this->inertia
            ->render('not_found', [
                'path' => $this->currentRoute->getUri()?->getPath() ?? 'unknown',
                'home' => $this->urlGenerator->generate('home'),
            ])
            ->withStatus(Status::NOT_FOUND);
    }
}
