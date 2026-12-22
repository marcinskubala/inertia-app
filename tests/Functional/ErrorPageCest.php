<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\FunctionalTester;
use HttpSoft\Message\ServerRequest;
use MaskuLabs\InertiaPsr\Support\Header;

use function json_decode;
use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertIsArray;
use function PHPUnit\Framework\assertSame;

use const JSON_THROW_ON_ERROR;

final class ErrorPageCest
{
    public function inertiaNotFound(FunctionalTester $tester): void
    {
        $response = $tester->sendRequest(
            new ServerRequest(uri: '/non-existent-page', headers: [
                Header::Inertia->value => 'true',
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'text/html, application/xhtml+xml',
            ]),
        );

        assertSame(404, $response->getStatusCode());
        assertSame('true', $response->getHeaderLine(Header::Inertia->value));

        $page = json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);
        assertIsArray($page);
        assertSame('error', $page['component']);
        assertIsArray($page['props']);
        assertSame(404, $page['props']['status']);
    }

    public function apiNotFound(FunctionalTester $tester): void
    {
        $response = $tester->sendRequest(
            new ServerRequest(uri: '/non-existent-page', headers: [
                'Accept' => 'application/json',
            ]),
        );

        assertSame(404, $response->getStatusCode());
        assertFalse($response->hasHeader(Header::Inertia->value));
        assertSame('', $response->getBody()->getContents());
    }
}
