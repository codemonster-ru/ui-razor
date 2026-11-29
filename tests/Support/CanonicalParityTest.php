<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Support;

use Codemonster\Ui\UiComponentProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CanonicalParityTest extends TestCase
{
    private static string $workspace;
    private static RazorFixtureRenderer $renderer;

    public static function setUpBeforeClass(): void
    {
        self::$workspace = sys_get_temp_dir() . '/cm-parity-' . bin2hex(random_bytes(10));
        self::$renderer = new RazorFixtureRenderer(self::$workspace);
    }

    public static function tearDownAfterClass(): void
    {
        foreach (['views', 'cache', 'components'] as $dir) {
            foreach (glob(self::$workspace . '/' . $dir . '/*') ?: [] as $file) {
                unlink($file);
            }
            rmdir(self::$workspace . '/' . $dir);
        }
        rmdir(self::$workspace);
    }

    public function testRegistersExactlyTheCanonicalCatalog(): void
    {
        $registered = array_keys(UiComponentProvider::withCache(self::$workspace . '/components')->components());
        sort($registered);
        self::assertCount(60, $registered);
        self::assertSame(CanonicalFixtures::components(), $registered);
        self::assertCount(178, iterator_to_array(CanonicalFixtures::cases()));
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function cases(): iterable
    {
        return CanonicalFixtures::cases();
    }

    #[DataProvider('cases')]
    public function testRendersCanonicalCase(string $slug, string $case, string $expected): void
    {
        self::assertSame(
            SignificantDom::normalize(CanonicalFixtures::read($expected)),
            SignificantDom::normalize(self::$renderer->render($slug, $case)),
        );
    }
}
