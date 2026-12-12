# CodeMonster UI for Annabel Razor

Server-rendered CodeMonster UI components for standalone PHP, Annabel Framework,
and applications using Annabel Razor. The package implements the `cm` catalog
with shared markup, tokens, styles, icons, and optional Vanilla Runtime.

This repository maintains and releases the Razor adapter for CodeMonster UI.
For the published 1.x API, use the
[v1.1.0 README](https://github.com/codemonster-ru/ui-razor/tree/v1.1.0).
See [compatibility and release verification](docs/release.md) for evidence.

## Installation

```shell
composer require codemonster-ru/ui-razor:^2.0
```

The package requires PHP 8.2 or later, Composer 2, Razor 2.1 and View 2.1.
Node.js is used to build and verify the library. A PHP consumer installs the
bundled CSS, icon and JavaScript artifacts through Composer.

## Standalone bootstrap

Provision private, writable application and UI cache directories outside the
document root, under non-replaceable parent directories. The PHP identity
reads the trusted app and package view roots. Use a fresh cache directory for
each release, and retain the previous directory only while its release is
recoverable. The following code uses the application's already provisioned
paths.

```php
use Codemonster\Razor\Components\ComponentRegistry;
use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\UiComponentProvider;
use Codemonster\View\Locator\DefaultLocator;

$components = new ComponentRegistry();
$components->register(UiComponentProvider::withCache($privateUiCache));

$razor = new RazorEngine(
    new DefaultLocator($trustedApplicationViews),
    cachePath: $privateApplicationCache,
    components: $components,
);

echo $razor->render('welcome', ['title' => 'Welcome']);
```

```html
<cm-container element="main">
  <cm-card>
    <razor-slot name="header"><h1>{{ $title }}</h1></razor-slot>
    <cm-button href="/account">Continue</cm-button>
  </cm-card>
</cm-container>
```

In Annabel Framework, inject the application `ComponentRegistry`
into the application provider and register `UiComponentProvider` during
provider registration. The Framework View service then uses the same registry
for Razor. Use an explicit, independently scoped cache for the UI views.
Applications that construct their own trusted package locator can use
`new UiComponentProvider($packageViewEngine)`.

## Assets

Publish a complete immutable directory during deployment:

```php
use Codemonster\Ui\Assets\AssetManifest;
use Codemonster\Ui\Assets\AssetPublisher;

(new AssetPublisher(AssetManifest::packaged()))->publish($publicReleaseAssetDirectory);
```

Link `css/tokens/tokens.css` and `css/css/styles.css` in that order. Keep
their relative imports and font files together. Optional utilities are at
`css/utilities/utilities.css`. Interactive pages load an external module that
imports `js/runtime.mjs` or the narrower `js/runtime-forms.mjs`.
See [assets and runtime integration](docs/platform.md).

## Component gallery

```shell
composer install
npm run contracts
php -S 127.0.0.1:8128 -t examples/gallery/public examples/gallery/public/index.php
```

Open [the local gallery](http://127.0.0.1:8128/). The gallery uses the shipped
resources and renders all pinned states through Razor. Its separate forms
and composition pages demonstrate progressive enhancement and native fallback.

## Documentation

- [Component reference](docs/components.md)
- [Runtime, native forms, theming, CSP and assets](docs/platform.md)
- [Migration from 1.x](docs/migration.md)
- [Compatibility and release policy](docs/release.md)
- [Canonical baseline](docs/baseline.md)
- [Development](CONTRIBUTING.md)

[MIT](LICENSE)
