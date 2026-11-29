<?php

declare(strict_types=1);

namespace Codemonster\Ui\Layouts;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;

final readonly class CmLayoutArea implements ComponentInterface
{
    /** @param 'header'|'sidebar'|'content'|'aside'|'footer' $area */
    public function __construct(private EngineInterface $views, private string $area)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $element = match ($this->area) {
            'header' => $props->oneOf('as', ['header', 'div', 'section'], 'header'),
            'footer' => $props->oneOf('as', ['footer', 'div', 'section'], 'footer'),
            'content' => $props->oneOf('as', ['main', 'article', 'section', 'div'], 'main'),
            default => $props->oneOf('as', ['aside', 'nav', 'section', 'div'], 'aside'),
        };
        $modifier = match ($this->area) {
            'header' => $props->bool('sticky', true) ? 'sticky' : null,
            'content' => $props->bool('padded', true) ? 'padded' : null,
            'sidebar', 'aside' => $props->oneOf('appearance', ['default', 'plain'], 'default') === 'plain' ? 'plain' : null,
            default => null,
        };
        $attributes = new AttributeBag($props->remaining());
        $base = 'cm-' . $this->area . '-area';
        $classes = (new ClassBuilder())->add(
            $base,
            $modifier === null ? null : $base . '--' . $modifier,
            $attributes->text('class'),
        )->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('layouts.area', [
            'element' => $element,
            'classes' => $classes,
            'attributes' => $attributes->without(['class'])->render(),
            'innerClass' => in_array($this->area, ['sidebar', 'aside'], true) ? $base . '__inner' : null,
            'content' => $context->slot('default'),
        ])));
    }
}
