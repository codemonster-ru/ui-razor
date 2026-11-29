<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\Components\CmContainer;
use Codemonster\Ui\Components\CmGrid;
use Codemonster\Ui\Components\CmInline;
use Codemonster\Ui\Components\CmSection;
use Codemonster\Ui\Components\CmStack;
use Codemonster\View\Locator\DefaultLocator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CmLayoutPrimitivesParityTest extends TestCase
{
    #[DataProvider('semanticRootProvider')]
    public function testRendersApprovedSemanticRootsAndForwardsConsumerAttributes(
        string $slug,
        string $element,
    ): void {
        $actual = $this->component($slug)->render(new ComponentRenderContext([
            'element' => $element,
            'class' => 'consumer',
            'data-layout' => $element,
        ], [
            'default' => static fn (): RenderedHtml => RenderedHtml::fromTrustedString('Content'),
        ]))->value();

        self::assertStringContainsString("<{$element} class=\"cm-{$slug} consumer\" data-layout=\"{$element}\">", $actual);
        self::assertStringContainsString("Content</{$element}>", $actual);
    }

    #[DataProvider('containerSizeProvider')]
    public function testRendersEveryContainerSize(string $size): void
    {
        $actual = $this->component('container')->render(new ComponentRenderContext([
            'size' => $size,
        ], [
            'default' => static fn (): RenderedHtml => RenderedHtml::fromTrustedString('Content'),
        ]))->value();

        self::assertStringContainsString("class=\"cm-container cm-container--{$size}\"", $actual);
    }

    /** @return iterable<string, array{string, string}> */
    public static function semanticRootProvider(): iterable
    {
        $elements = [
            'container' => ['div', 'main', 'section'],
            'stack' => ['div', 'section', 'ul', 'ol'],
            'inline' => ['div', 'nav', 'ul'],
            'section' => ['section', 'div', 'article', 'aside'],
            'grid' => ['div', 'section', 'ul', 'ol'],
        ];

        foreach ($elements as $slug => $supported) {
            foreach ($supported as $element) {
                yield "{$slug}-{$element}" => [$slug, $element];
            }
        }
    }

    /** @return iterable<string, array{string}> */
    public static function containerSizeProvider(): iterable
    {
        foreach (['md', 'lg', 'xl', '2xl'] as $size) {
            yield $size => [$size];
        }
    }

    private function component(string $slug): ComponentInterface
    {
        $views = new RazorEngine(new DefaultLocator(dirname(__DIR__, 2) . '/resources/views'),
            cachePath: sys_get_temp_dir() . '/codemonster-ui-layout-parity-' . bin2hex(random_bytes(6)));
        return match ($slug) {
            'container' => new CmContainer($views),
            'grid' => new CmGrid($views),
            'inline' => new CmInline($views),
            'section' => new CmSection($views),
            'stack' => new CmStack($views),
            default => throw new \InvalidArgumentException("Unknown layout primitive [{$slug}]."),
        };
    }
}
