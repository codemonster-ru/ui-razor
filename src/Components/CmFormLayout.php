<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\CssValue;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;

final readonly class CmFormLayout implements ComponentInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $mode = $props->oneOf('mode', ['stacked', 'horizontal', 'responsive'], 'stacked');
        $width = $props->nullableString('label-width', 'minmax(10rem, 25%)');
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())
            ->add('cm-form-layout', 'cm-form-layout--' . $mode, $attributes->text('class'))->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.form-layout', [
            'classes' => $classes,
            'width' => $width === null ? null : CssValue::gridTrack($width),
            'attributes' => $attributes->without(['class', 'style'])->render(),
            'content' => $context->slot('default'),
        ])));
    }
}
