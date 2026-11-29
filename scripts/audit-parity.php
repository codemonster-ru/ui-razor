<?php

declare(strict_types=1);

use Codemonster\Ui\Tests\Support\CanonicalFixtures;
use Codemonster\Ui\Tests\Support\RazorFixtureRenderer;
use Codemonster\Ui\Tests\Support\SignificantDom;

require dirname(__DIR__) . '/tests/bootstrap.php';

$workspace = dirname(__DIR__) . '/.cache/audit';
$renderer = new RazorFixtureRenderer($workspace);
$results = [];
$count = 0;

function difference(mixed $expected, mixed $actual, string $path = ''): array
{
    if (is_array($expected) && is_array($actual)) {
        foreach (array_unique([...array_keys($expected), ...array_keys($actual)]) as $key) {
            if (($expected[$key] ?? null) !== ($actual[$key] ?? null)) {
                return difference($expected[$key] ?? null, $actual[$key] ?? null, $path . '/' . $key);
            }
        }
    }

    return ['path' => $path, 'expected' => $expected, 'actual' => $actual];
}

foreach (CanonicalFixtures::cases() as $name => [$slug, $input, $expected]) {
    ++$count;
    try {
        $want = SignificantDom::normalize(CanonicalFixtures::read($expected));
        $actual = SignificantDom::normalize($renderer->render($slug, $input));
        $results[$name] = $want === $actual ? ['status' => 'PASS'] : ['status' => 'FAIL', ...difference($want, $actual)];
    } catch (Throwable $error) {
        $cause = $error->getPrevious() ?? $error;
        $results[$name] = ['status' => 'ERROR', 'message' => $cause->getMessage()];
    }
}
if ($count !== 178) {
    throw new RuntimeException('Expected all 178 pinned fixtures.');
}

echo json_encode($results, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(count(array_filter($results, static fn (array $case): bool => $case['status'] === 'PASS')) === $count ? 0 : 1);
