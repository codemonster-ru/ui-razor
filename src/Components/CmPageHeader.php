<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final readonly class CmPageHeader implements ComponentInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $title = $props->nullableString('title');
        $description = $props->nullableString('description');
        $breadcrumbs = $props->array('breadcrumbs');
        $heading = $props->positiveInt('heading-level', 1);
        if ($heading > 6) {
            throw new InvalidArgumentException('A heading level must be in the range 1 through 6.');
        }
        $crumbs = $context->hasSlot('breadcrumbs') ? $context->slot('breadcrumbs') : null;
        if ($crumbs === null && $breadcrumbs !== []) {
            $crumbs = (new CmBreadcrumbs($this->views))->render(new ComponentRenderContext(['items' => $breadcrumbs], []));
        }
        $attributes = new AttributeBag($props->remaining());

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.page-header', [
            'classes' => (new ClassBuilder())->add('cm-page-header', $attributes->text('class'))->value(),
            'attributes' => $attributes->without(['class'])->render(),
            'heading' => 'h' . $heading,
            'title' => $context->hasSlot('title') ? $context->slot('title') : $title,
            'description' => $context->hasSlot('description') ? $context->slot('description') : $description,
            'breadcrumbs' => $crumbs,
            'actions' => $context->hasSlot('actions') ? $context->slot('actions') : null,
        ])));
    }
}
