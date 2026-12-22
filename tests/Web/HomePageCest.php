<?php

declare(strict_types=1);

namespace App\Tests\Web;

use App\Tests\Support\WebTester;

use function PHPUnit\Framework\assertSame;

final class HomePageCest
{
    public function base(WebTester $I): void
    {
        $I->wantTo('home page works.');
        $I->amOnPage('/');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('#app');
        assertSame('home', $I->grabInertiaPage()['component']);
    }
}
