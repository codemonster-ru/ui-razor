<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Support;

use RuntimeException;

final class CanonicalFixtures
{
    public static function root(): string
    {
        $root = dirname(__DIR__, 2);
        $config = json_decode(self::read($root . '/contracts/cohort.json'), true, flags: JSON_THROW_ON_ERROR);
        $directory = $root . '/.cache/contracts';
        if (!is_file($directory . '/.source-commit') || !is_array($config)
            || trim(self::read($directory . '/.source-commit')) !== ($config['commit'] ?? null)) {
            throw new RuntimeException('Pinned UI fixtures are missing or stale. Run npm run contracts.');
        }

        return $directory;
    }

    public static function read(string $path): string
    {
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('Unable to read canonical fixture: ' . $path);
        }

        return $contents;
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function cases(): iterable
    {
        $root = self::root();
        foreach (glob($root . '/*/manifest.json') ?: [] as $manifest) {
            $directory = dirname($manifest);
            $slug = basename($directory);
            foreach (glob($directory . '/cases/*.case.json') ?: [] as $case) {
                $basename = basename($case, '.case.json');
                $expected = $directory . '/cases/' . $basename . '.html';
                if (!is_file($expected)) {
                    throw new RuntimeException('Missing canonical HTML for ' . $slug . '/' . $basename);
                }
                yield $slug . '/' . $basename => [$slug, $case, $expected];
            }
        }
    }

    /** @return list<string> */
    public static function components(): array
    {
        $components = array_map(static fn (string $file): string => basename(dirname($file)), glob(self::root() . '/*/manifest.json') ?: []);
        sort($components, SORT_STRING);

        return $components;
    }
}
