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

final readonly class CmAuthLayout implements ComponentInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $element = $props->oneOf('as', ['main', 'section', 'article', 'div'], 'main');
        $title = $props->nullableString('title');
        $description = $props->nullableString('description');
        $fill = $props->bool('fill-viewport', true);
        $centered = $props->bool('centered', true);
        $surface = $props->bool('surface', true);
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())->add('cm-auth-layout', $attributes->text('class'))
            ->addWhen($fill, 'cm-page-layout--fill-viewport')
            ->addWhen($centered, 'cm-page-layout--centered')->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('layouts.auth-layout', [
            'element' => $element,
            'classes' => $classes,
            'attributes' => $attributes->without(['class'])->render(),
            'surface' => $surface,
            'brand' => $context->hasSlot('brand') ? $context->slot('brand') : null,
            'title' => $context->hasSlot('title') ? $context->slot('title') : $title,
            'description' => $context->hasSlot('description') ? $context->slot('description') : $description,
            'body' => $context->slot('default'),
            'footer' => $context->hasSlot('footer') ? $context->slot('footer') : null,
        ])));
    }
}
