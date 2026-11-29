<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\Components\CmProgressBar;
use Codemonster\Ui\Components\CmProgressSpinner;
use Codemonster\View\Locator\DefaultLocator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class CmProgressComponentsTest extends TestCase
{
    public function testNormalizesAndClampsProgressBarNumbers(): void
    {
        $html = $this->component('progress-bar')->render(new ComponentRenderContext([
            'label' => 'Upload progress',
            'value' => 140,
            'max' => 120,
            'show-value' => true,
        ], []))->value();

        self::assertStringContainsString('aria-valuemax="120" aria-valuenow="120"', $html);
        self::assertStringContainsString('style="inline-size: 100%"', $html);
        self::assertStringContainsString('>100%</span>', $html);
    }

    public function testRejectsEmptyAccessibleLabels(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('ProgressSpinner label must be a non-empty string.');
        $this->component('progress-spinner')->render(new ComponentRenderContext(['label' => ' '], []));
    }

    public function testProgressSpinnerOwnsIndeterminateAriaState(): void
    {
        $html = $this->component('progress-spinner')->render(new ComponentRenderContext([
            'label' => 'Loading reports',
            'aria-valuemin' => '0',
            'aria-valuemax' => '100',
            'aria-valuenow' => '50',
        ], []))->value();

        self::assertStringNotContainsString('aria-valuemin', $html);
        self::assertStringNotContainsString('aria-valuemax', $html);
        self::assertStringNotContainsString('aria-valuenow', $html);
    }

    private function component(string $slug): CmProgressBar|CmProgressSpinner
    {
        $views = new RazorEngine(
            new DefaultLocator(dirname(__DIR__, 2) . '/resources/views'),
            cachePath: sys_get_temp_dir() . '/codemonster-ui-progress-' . bin2hex(random_bytes(6)),
        );

        return match ($slug) {
            'progress-bar' => new CmProgressBar($views),
            'progress-spinner' => new CmProgressSpinner($views),
            default => throw new InvalidArgumentException("Unknown progress component [{$slug}]."),
        };
    }
}
