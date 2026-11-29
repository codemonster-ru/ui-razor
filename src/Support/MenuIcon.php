<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Components\CmIcon;
use Codemonster\View\EngineInterface;

final class MenuIcon
{
    public static function render(EngineInterface $views, ?string $name, ?string $class = null): ?RenderedHtml
    {
        if ($name === null) {
            return null;
        }

        return (new CmIcon($views))->render(new ComponentRenderContext([
            'icon' => $name,
            'class' => $class,
            'size' => $class === null ? 'var(--cm-icon-size-sm)' : null,
        ], []));
    }
}
