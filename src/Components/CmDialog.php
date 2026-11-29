<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\DomId;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final class CmDialog implements ComponentInterface
{
    public function __construct(private readonly EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = DomId::required($props->string('id'));
        $title = $props->nullableString('title');
        $description = $props->nullableString('description');
        $open = $props->bool('open', $props->bool('default-open'));
        $closeLabel = $props->string('close-label', 'Close');
        $dismissible = $props->bool('dismissible', true);
        $size = $props->oneOf('size', ['sm', 'md', 'lg'], 'md');
        $dividers = $props->bool('dividers');
        $ariaLabel = $props->nullableString('aria-label');
        $labelledBy = $props->nullableString('aria-labelledby');
        $describedBy = $props->nullableString('aria-describedby');
        $closeOnEscape = $props->bool('close-on-escape', true);
        $header = $context->hasSlot('header') ? $context->slot('header') : null;
        $hasTitle = ($title !== null && trim($title) !== '') || $header !== null;
        $hasDescription = $context->hasSlot('description') || ($description !== null && $description !== '');
        if ((!$hasTitle && !$ariaLabel && !$labelledBy) || trim($closeLabel) === '') {
            throw new InvalidArgumentException('An accessible name and close label are required.');
        }
        $relation = (new AttributeBag([
            'aria-label' => $ariaLabel,
            'aria-labelledby' => $labelledBy ?? ($ariaLabel === null && $hasTitle ? $id . '-title' : null),
            'aria-describedby' => $describedBy ?? ($hasDescription ? $id . '-description' : null),
            'data-cm-dialog-close-on-escape' => $closeOnEscape ? null : 'false',
        ]))->render();
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())
            ->add('cm-dialog')
            ->add("cm-dialog--{$size}")
            ->addWhen($dividers, 'cm-dialog--dividers')
            ->addWhen($open, 'cm-dialog--open')
            ->add($this->optionalString($attributes->get('class')))
            ->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.dialog', [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'relation' => $relation,
            'hasTitle' => $hasTitle,
            'open' => $open,
            'closeLabel' => $closeLabel,
            'dismissible' => $dismissible,
            'header' => $header,
            'descriptionContent' => $context->hasSlot('description') ? $context->slot('description') : $description,
            'customDescription' => $context->hasSlot('description'),
            'hasDescription' => $hasDescription,
            'actions' => $context->hasSlot('actions') ? $context->slot('actions') : null,
            'body' => $context->slot('default'),
            'footer' => $context->hasSlot('footer') ? $context->slot('footer') : null,
            'classes' => $classes,
            'attributes' => $attributes->without(['class', 'id', 'open', 'dismissible', 'aria-label', 'data-cm-dialog-close-on-escape', 'aria-labelledby', 'aria-describedby', 'data-cm-controller', 'data-cm-dialog-state', 'data-cm-dialog-dismissible'])->render(),
        ]), "\r\n"));
    }

    private function optionalString(mixed $value): ?string
    {
        if ($value === null || is_string($value)) return $value;
        throw new InvalidArgumentException('Component attribute [class] must be a string.');
    }
}
