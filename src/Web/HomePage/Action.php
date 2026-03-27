<?php

declare(strict_types=1);

namespace App\Web\HomePage;

use App\Shared\ApplicationParams;
use MaskuLabs\InertiaPsr\InertiaInterface;
use MaskuLabs\InertiaPsr\Response\ResponseInterface;

final readonly class Action
{
    public function __construct(
        private InertiaInterface $inertia,
        private ApplicationParams $applicationParams,
    ) {}

    public function __invoke(): ResponseInterface
    {
        return $this->inertia
            ->share([
                'appName' => $this->applicationParams->name,
            ])
            ->render('home');
    }
}
