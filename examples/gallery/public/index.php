<?php

declare(strict_types=1);

use Codemonster\Razor\Components\ComponentRegistry;
use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\Assets\AssetManifest;
use Codemonster\Ui\Tests\Support\CanonicalFixtures;
use Codemonster\Ui\Tests\Support\RazorFixtureRenderer;
use Codemonster\Ui\UiComponentProvider;
use Codemonster\View\Locator\DefaultLocator;

require dirname(__DIR__, 3) . '/tests/bootstrap.php';

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function query(string $name, string $default = ''): string
{
    return is_string($_GET[$name] ?? null) ? $_GET[$name] : $default;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path === '/gallery.mjs' || $path === '/gallery.css') {
    if (PHP_SAPI === 'cli-server') {
        return false;
    }
}
if ($path === '/avatar.png') {
    header('Content-Type: image/png');
    header('X-Content-Type-Options: nosniff');
    readfile(dirname(__DIR__, 3) . '/.cache/reference/examples/vanilla/avatar.png');
    exit;
}
if (is_string($path) && str_starts_with($path, '/asset/')) {
    $name = substr($path, 7);
    $manifest = AssetManifest::packaged();
    $item = $manifest->artifacts()[$name] ?? null;
    if ($item === null) {
        http_response_code(404);
        exit;
    }
    $manifest->verify($name);
    header('Content-Type: ' . $item['mediaType']);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600');
    readfile($manifest->sourcePath($name));
    exit;
}

$styleAttributes = query('csp') === 'strict' ? "'none'" : "'unsafe-inline'";
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; script-src 'self'; style-src 'self'; style-src-attr " . $styleAttributes . "; object-src 'none'; base-uri 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
header('Content-Type: text/html; charset=UTF-8');

$theme = query('theme', 'system');
if (!in_array($theme, ['light', 'dark', 'system'], true)) {
    $theme = 'system';
}
$testPage = query('demo');
$selected = query('case');
$bare = query('frame') === '1';
$runtime = query('runtime') !== 'off';
$platform = query('platform', 'razor');
$cases = iterator_to_array(CanonicalFixtures::cases());
$show = static fn (string $href): string => '?' . http_build_query(['case' => $href, 'theme' => $theme]);
$cache = dirname(__DIR__, 3) . '/.cache/gallery';
if (!is_dir($cache)) {
    mkdir($cache, 0700, true);
}

$markup = null;
if ($testPage !== '') {
    if (!in_array($testPage, ['forms', 'fallback', 'compositions'], true)) {
        http_response_code(404);
        exit;
    }
    foreach (['ui-cache', 'app-cache'] as $directory) {
        if (!is_dir($cache . '/' . $directory)) {
            mkdir($cache . '/' . $directory, 0700);
        }
    }
    $registry = new ComponentRegistry();
    $registry->register(UiComponentProvider::withCache($cache . '/ui-cache'));
    $engine = new RazorEngine(new DefaultLocator(dirname(__DIR__) . '/views'), cachePath: $cache . '/app-cache', components: $registry);
    $choice = is_string($_POST['choice'] ?? null) ? $_POST['choice'] : '';
    $date = is_string($_POST['date'] ?? null) ? $_POST['date'] : '';
    $submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    $markup = $engine->render($testPage, [
        'choice' => $choice === '' && !$submitted ? 'weekly' : $choice,
        'date' => $date === '' && !$submitted ? '2026-08-13' : $date,
        'error' => $submitted && $choice === '' ? 'Select a frequency.' : null,
    ]);
} elseif ($selected !== '') {
    if (!isset($cases[$selected])) {
        http_response_code(404);
        exit;
    }
    [$component, $input, $expected] = $cases[$selected];
    $slice = $cache . '/fixture-' . bin2hex(random_bytes(9));
    $fixture = new RazorFixtureRenderer($slice);
    try {
        $markup = $platform === 'vanilla' ? CanonicalFixtures::read($expected) : $fixture->render($component, $input);
    } finally {
        foreach (['views', 'cache', 'components'] as $directory) {
            foreach (glob($slice . '/' . $directory . '/*') ?: [] as $file) {
                unlink($file);
            }
            rmdir($slice . '/' . $directory);
        }
        rmdir($slice);
    }
}
if (query('fragment') === '1' && $markup !== null) {
    echo $markup;
    exit;
}
?><!doctype html>
<html lang="en" data-cm-theme="<?= escape($theme) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CodeMonster UI Razor Gallery</title>
  <link rel="stylesheet" href="/asset/css/tokens/tokens.css">
  <link rel="stylesheet" href="/asset/css/css/styles.css">
  <link rel="stylesheet" href="/gallery.css">
  <?php if ($runtime): ?><script type="module" src="/gallery.mjs"></script><?php endif; ?>
</head>
<body<?= $bare ? ' class="gallery-frame"' : '' ?>>
<?php if (!$bare): ?>
<header class="gallery-header">
  <a class="gallery-brand" href="/">CodeMonster UI Razor</a>
  <nav aria-label="Examples">
    <a href="/?demo=forms">Forms</a>
    <a href="/?demo=compositions">Compositions</a>
  </nav>
  <nav aria-label="Theme">
    <?php foreach (['light', 'dark', 'system'] as $choice): ?>
    <a href="?<?= escape(http_build_query(['case' => $selected, 'demo' => $testPage, 'theme' => $choice])) ?>"
      <?= $theme === $choice ? 'aria-current="true"' : '' ?>><?= escape(ucfirst($choice)) ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<?php endif; ?>
<?php if ($bare): ?>
<div id="fixture"><?= $markup ?></div>
<?php else: ?>
<main class="gallery-main">
  <?php if ($markup === null): ?>
  <h1>Component gallery</h1>
  <section class="gallery-index" aria-label="Components">
    <?php foreach (CanonicalFixtures::components() as $slug): ?>
    <section><h2><?= escape(ucwords(str_replace('-', ' ', $slug))) ?></h2>
      <ul><?php foreach ($cases as $caseId => [$caseSlug]): ?>
        <?php if ($caseSlug === $slug): ?><li><a href="<?= escape($show($caseId)) ?>"><?= escape(substr($caseId, strlen($slug) + 1)) ?></a></li><?php endif; ?>
      <?php endforeach; ?></ul>
    </section>
    <?php endforeach; ?>
  </section>
  <?php else: ?>
  <p><a href="/">All components</a></p>
  <h1><?= escape($selected !== '' ? ucwords(str_replace(['-', '/'], [' ', ' / '], $selected)) : ucfirst($testPage)) ?></h1>
  <section id="fixture" aria-label="Example"><?= $markup ?></section>
  <?php endif; ?>
</main>
<?php endif; ?>
</body></html>
