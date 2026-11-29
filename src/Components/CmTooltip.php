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

final class CmTooltip implements ComponentInterface
{
    public function __construct(private readonly EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = DomId::required($props->string('id'));
        $label = $props->string('label');
        $content = $props->string('content', $props->string('text'));
        $customTrigger = $context->slot('default');
        $custom = trim($customTrigger->value()) !== '';
        $openDelay = $props->nullableNonNegativeInt('open-delay');
        $portal = $props->nullableString('teleport-to');
        $inline = $props->bool('disable-teleport');
        if ($portal !== null && $portal !== 'body' && preg_match('/^#[a-zA-Z][a-zA-Z0-9_-]*$/D', $portal) !== 1) {
            throw new InvalidArgumentException('Tooltip portal must be body or an HTML identifier selector.');
        }
        $runtimeOptions = (new AttributeBag([
            'data-cm-tooltip-open-delay' => $openDelay,
            'data-cm-tooltip-teleport-to' => $inline ? null : $portal,
        ]))->render();
        $visible = $props->bool('default-visible');
        $placement = $props->oneOf('placement', ['top', 'bottom', 'start', 'end'], 'top');
        $delay = $props->oneOf('delay', ['none', 'short', 'long'], 'short');
        if ((!$custom && trim($label) === '' && !$context->hasSlot('trigger')) || (trim($content) === '' && !$context->hasSlot('content'))) {
            throw new InvalidArgumentException('Tooltip id, label, and content must be non-empty strings.');
        }
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())
            ->add('cm-tooltip', "cm-tooltip--{$placement}", "cm-tooltip--delay-{$delay}")
            ->addWhen($visible, 'cm-tooltip--visible')
            ->add($this->optionalString($attributes->get('class')))
            ->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.tooltip', [
            'id' => $id,
            'label' => $label,
            'runtimeOptions' => $runtimeOptions,
            'customTrigger' => $custom ? $customTrigger : null,
            'trigger' => $context->hasSlot('trigger') ? $context->slot('trigger') : $label,
            'contentBody' => $context->hasSlot('content') ? $context->slot('content') : $content,
            'visible' => $visible,
            'classes' => $classes,
            'attributes' => $attributes->without(['class', 'data-cm-controller', 'data-cm-tooltip-open-delay', 'data-cm-tooltip-teleport-to'])->render(),
        ]), "\r\n"));
    }

    private function optionalString(mixed $value): ?string
    {
        if ($value === null || is_string($value)) return $value;
        throw new InvalidArgumentException('Component attribute [class] must be a string.');
    }
}
