<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Support;

use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\UiComponentProvider;
use Codemonster\View\Locator\DefaultLocator;

final class TestProvider
{
    public static function create(string $root): UiComponentProvider
    {
        return new UiComponentProvider(new RazorEngine(
            new DefaultLocator(dirname(__DIR__, 2) . '/resources/views'),
            cachePath: $root,
        ));
    }
}
