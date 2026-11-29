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
use Codemonster\Ui\Support\SelectOptions;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final class CmSelect implements ComponentInterface
{
    public function __construct(private readonly EngineInterface $views) {}

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = DomId::required($props->string('id'));
        $placement = $props->oneOf('placement', ['bottom-start', 'bottom-end'], 'bottom-start');
        $portal = $props->nullableString('teleport-to');
        $inline = $props->bool('disable-teleport');
        if ($portal !== null && $portal !== 'body' && preg_match('/^#[a-zA-Z][a-zA-Z0-9_-]*$/D', $portal) !== 1) {
            throw new InvalidArgumentException('Select portal must be body or an HTML identifier selector.');
        }

        $options = SelectOptions::normalize($props->array('options'));
        $value = $props->string('value');
        $placeholder = $props->nullableString('placeholder');
        $size = $props->oneOf('size', ['sm', 'md', 'lg'], 'md');
        $invalid = $props->bool('invalid');
        $disabled = $props->bool('disabled');
        $required = $props->bool('required');
        $clearable = $props->bool('clearable');
        $clearLabel = $props->string('clearLabel', 'Clear selection');
        $hasClear = $clearable && !$disabled;
        $attributes = new AttributeBag($props->remaining());
        $name = $this->optionalString($attributes->get('name'));
        $form = (new AttributeBag(['form' => $attributes->text('form')]))->render();
        $classes = (new ClassBuilder())->add('cm-select', "cm-select--{$size}")
            ->addWhen($invalid, 'cm-select--invalid')->add($this->optionalString($attributes->get('class')))->value();

        $label = '';

        foreach ($options as $option) {
            if ($value !== '' && $option['value'] === $value) {
                $label = $option['label'];
            }
        }

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.select', [
            'id' => $id, 'listboxId' => "{$id}-listbox", 'options' => $options, 'value' => $value,
            'label' => $label !== '' ? $label : (string) $placeholder, 'placeholder' => $placeholder,
            'invalid' => $invalid, 'disabled' => $disabled, 'required' => $required, 'classes' => $classes,
            'hasClear' => $hasClear, 'clearLabel' => $clearLabel, 'name' => $name,
            'form' => $form,
            'teleport' => $inline ? null : $portal,
            'placement' => $placement === 'bottom-end' ? $placement : null,
            'leading' => $context->hasSlot('leading') ? $context->slot('leading') : null,
            'trailing' => $context->hasSlot('trailing') ? $context->slot('trailing') : null,
            'attributes' => $attributes
                ->without(['class', 'id', 'name', 'form', 'value', 'disabled', 'required', 'type', 'role', 'aria-invalid', 'aria-expanded',
                    'aria-required', 'aria-controls', 'aria-haspopup', 'data-cm-select-teleport-to', 'data-cm-filled'])
                ->render(),
        ]), "\r\n"));
    }

    private function optionalString(mixed $value): ?string
    {
        if ($value === null || is_string($value)) return $value;
        throw new InvalidArgumentException('Component attribute must be a string.');
    }
}
