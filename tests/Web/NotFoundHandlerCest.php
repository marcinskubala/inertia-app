<?php

declare(strict_types=1);

namespace App\Tests\Web;

use App\Tests\Support\WebTester;

use function PHPUnit\Framework\assertSame;

final class NotFoundHandlerCest
{
    public function nonExistentPage(WebTester $I): void
    {
        $I->wantTo('see 404 page.');
        $I->amOnPage('/non-existent-page');
        $I->canSeeResponseCodeIs(404);
        $I->seeElement('#app');
        $page = $I->grabInertiaPage();
        assertSame('error', $page['component']);
        assertSame(404, $page['props']['status']);
    }
}
