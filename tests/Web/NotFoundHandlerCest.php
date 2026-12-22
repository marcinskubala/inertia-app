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
        assertSame('not_found', $page['component']);
        assertSame('/non-existent-page', $page['props']['path']);
    }

    public function returnHome(WebTester $I): void
    {
        $I->wantTo('check the home URL provided to the Inertia page.');
        $I->amOnPage('/non-existent-page');
        $I->canSeeResponseCodeIs(404);
        $home = $I->grabInertiaPage()['props']['home'];
        assertSame('/', $home);

        $I->amOnPage($home);
        $I->canSeeResponseCodeIs(200);
        assertSame('home', $I->grabInertiaPage()['component']);
    }
}
