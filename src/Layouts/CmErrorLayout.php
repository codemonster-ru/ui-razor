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

final readonly class CmErrorLayout implements ComponentInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $element = $props->oneOf('as', ['main', 'section', 'article', 'div'], 'section');
        $code = $props->stringOrNumber('code');
        $title = $props->nullableString('title');
        $description = $props->nullableString('description');
        $fill = $props->bool('fill-viewport', true);
        $centered = $props->bool('centered', true);
        $surface = $props->bool('surface', true);
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())->add('cm-error-layout', $attributes->text('class'))
            ->addWhen($fill, 'cm-page-layout--fill-viewport')
            ->addWhen($centered, 'cm-page-layout--centered')->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('layouts.error-layout', [
            'element' => $element,
            'classes' => $classes,
            'attributes' => $attributes->without(['class'])->render(),
            'surface' => $surface,
            'code' => $context->hasSlot('code') ? $context->slot('code') : $code,
            'title' => $context->hasSlot('title') ? $context->slot('title') : $title,
            'description' => $context->hasSlot('description') ? $context->slot('description') : $description,
            'actions' => $context->hasSlot('actions') ? $context->slot('actions') : null,
        ])));
    }
}
