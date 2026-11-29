<?php

declare(strict_types=1);

use Codemonster\Annabel\Application;
use Codemonster\Annabel\Providers\ViewServiceProvider;
use Codemonster\Razor\Components\ComponentRegistry;
use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\Assets\AssetManifest;
use Codemonster\Ui\Assets\AssetPublisher;
use Codemonster\Ui\UiComponentProvider;
use Codemonster\View\Locator\DefaultLocator;
use Codemonster\View\View;
use Composer\InstalledVersions;

[$script, $root, $profile] = $argv;
require $root . '/vendor/autoload.php';

if (InstalledVersions::getPrettyVersion('codemonster-ru/ui-razor') !== '2.0.0-rc.1'
    || InstalledVersions::getPrettyVersion('codemonster-ru/razor') !== 'v2.1.0') {
    throw new RuntimeException('Consumer did not install the qualified Composer distribution.');
}

foreach (['resources/views', 'private/ui-cache', 'private/razor'] as $dir) {
    if (!mkdir($root . '/' . $dir, 0700, true)) {
        throw new RuntimeException('Unable to create consumer directory.');
    }
}
file_put_contents($root . '/resources/views/welcome.razor.php', <<<'RAZOR'
<cm-container element="main"><cm-card>
  <razor-slot name="header"><h1>{{ $title }}</h1></razor-slot>
  <cm-button href="/help">Help</cm-button>
</cm-card></cm-container>
RAZOR);

$provider = UiComponentProvider::withCache($root . '/private/ui-cache');
if ($profile === 'framework') {
    if (InstalledVersions::getPrettyVersion('codemonster-ru/annabel') !== 'v1.17.1') {
        throw new RuntimeException('Unexpected Annabel Framework version.');
    }
    $app = new Application($root, autoBootstrap: false);
    (new ViewServiceProvider($app))->register();
    $app->make(ComponentRegistry::class)->register($provider);
    $output = $app->make(View::class)->render('welcome', ['title' => 'Hello <Razor>']);
} else {
    $registry = new ComponentRegistry();
    $registry->register($provider);
    $engine = new RazorEngine(new DefaultLocator($root . '/resources/views'), cachePath: $root . '/private/razor', components: $registry);
    $output = $engine->render('welcome', ['title' => 'Hello <Razor>']);
}
foreach (['<main class="cm-container', '<h1>Hello &lt;Razor&gt;</h1>', 'href="/help"'] as $expected) {
    if (!str_contains($output, $expected)) {
        throw new RuntimeException('Packaged rendering did not meet the consumer contract.');
    }
}

$manifest = AssetManifest::packaged();
$publisher = new AssetPublisher($manifest);
$assets = $publisher->publish($root . '/public/ui/2.0.0-rc.1');
if (count($assets) !== 210 || $assets !== $publisher->publish($root . '/public/ui/2.0.0-rc.1')) {
    throw new RuntimeException('Package publication did not preserve a complete generation.');
}

echo $profile . ' PASS — Composer dist, Razor SSR and immutable asset publication.' . PHP_EOL;
