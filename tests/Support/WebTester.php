<?php

declare(strict_types=1);

namespace App\Tests\Support;

use function json_decode;
use function PHPUnit\Framework\assertIsArray;
use function PHPUnit\Framework\assertIsString;

use const JSON_THROW_ON_ERROR;

/**
 * Inherited Methods
 * @method void wantTo($text)
 * @method void wantToTest($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause($vars = [])
 *
 * @SuppressWarnings(PHPMD)
*/
class WebTester extends \Codeception\Actor
{
    use _generated\WebTesterActions;

    /**
     * Read the initial Inertia page from the HTML response without executing JavaScript.
     *
     * @return array<string, mixed>
     */
    public function grabInertiaPage(): array
    {
        $json = $this->grabTextFrom('script[data-page="app"][type="application/json"]');
        assertIsString($json);

        $page = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        assertIsArray($page);

        return $page;
    }
}
