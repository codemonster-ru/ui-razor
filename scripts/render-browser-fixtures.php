<?php

declare(strict_types=1);

use Codemonster\Ui\Tests\Support\CanonicalFixtures;
use Codemonster\Ui\Tests\Support\RazorFixtureRenderer;

require dirname(__DIR__) . '/tests/bootstrap.php';

$root = sys_get_temp_dir() . '/ui-razor-browser-' . bin2hex(random_bytes(8));
$renderer = new RazorFixtureRenderer($root);
$html = [];
try {
    foreach (CanonicalFixtures::cases() as $key => [$component, $input]) {
        $html[$key] = $renderer->render($component, $input);
    }
    echo json_encode($html, JSON_THROW_ON_ERROR);
} finally {
    foreach (['views', 'cache', 'components'] as $directory) {
        foreach (glob($root . '/' . $directory . '/*') ?: [] as $path) {
            unlink($path);
        }
        rmdir($root . '/' . $directory);
    }
    rmdir($root);
}
