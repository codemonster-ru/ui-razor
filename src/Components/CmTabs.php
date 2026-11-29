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

final class CmTabs implements ComponentInterface
{
    public function __construct(private readonly EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = DomId::required($props->string('id'));
        $scrollControls = $props->bool('scroll-controls');
        $items = $this->items($props->array('items'));
        $requested = $props->nullableString('value');
        $defaultValue = $props->nullableString('default-value');
        $active = null;
        foreach ($items as $item) {
            if ($active === null && !$item['disabled']) {
                $active = $item;
            }
            if (!$item['disabled'] && $item['value'] === ($requested ?? $defaultValue)) {
                $active = $item;
                break;
            }
        }
        if ($active === null) throw new InvalidArgumentException('Tabs require at least one enabled item.');
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())->add('cm-tabs', $this->optionalString($attributes->get('class')))->value();

        $renderItems = [];
        $ids = [];
        foreach ($items as $item) {
            $tabSlot = $this->itemSlotName('tab', $item['value']);
            $panelSlot = $this->itemSlotName('panel', $item['value']);
            $activeItem = $item['value'] === $active['value'];
            $tabId = $item['tabId'] ?? "{$id}-tab-{$item['value']}";
            $panelId = $item['panelId'] ?? "{$id}-panel-{$item['value']}";
            foreach ([$tabId, $panelId] as $relationshipId) {
                if (isset($ids[$relationshipId])) {
                    throw new InvalidArgumentException('Tabs contain duplicate relationship IDs.');
                }
                $ids[$relationshipId] = true;
            }
            $renderItems[] = [
                ...$item,
                'active' => $activeItem,
                'panelId' => $panelId,
                'tabId' => $tabId,
                'customTabId' => $item['tabId'] !== null,
                'tab' => $context->hasSlot($tabSlot) ? $context->slot($tabSlot) : ($context->hasSlot('tab') ? $context->slot('tab') : $item['label']),
                'panel' => $context->hasSlot($panelSlot) ? $context->slot($panelSlot) : ($item['content'] ?? ($activeItem ? $context->slot('panel') : '')),
            ];
        }

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.tabs', [
            'id' => $id,
            'items' => $renderItems,
            'scrollControls' => $scrollControls,
            'activeValue' => $active['value'],
            'classes' => $classes,
            'attributes' => $attributes->without(['class', 'data-cm-controller', 'data-cm-tabs-value'])->render(),
        ]), "\r\n"));
    }

    /**
     * @param array<mixed> $values
     * @return list<array{value: string, label: string, content: ?string, disabled: bool, tabId: ?string, panelId: ?string}>
     */
    private function items(array $values): array
    {
        $items = [];
        $ids = [];
        foreach ($values as $value) {
            if (!is_array($value)
                || !is_string($value['value'] ?? null)
                || preg_match('/^[a-z][a-z0-9]*(?:-[a-z0-9]+)*$/D', $value['value']) !== 1
                || isset($ids[$value['value']])
                || !is_string($value['label'] ?? null)
                || trim($value['label']) === ''
                || (isset($value['tabId']) && !is_string($value['tabId']))
                || (isset($value['panelId']) && !is_string($value['panelId']))
                || (isset($value['content']) && !is_string($value['content']))
                || (isset($value['disabled']) && !is_bool($value['disabled']))) {
                throw new InvalidArgumentException('Component prop [items] contains an invalid Tab item.');
            }
            $ids[$value['value']] = true;
            $items[] = [
                'value' => $value['value'],
                'label' => $value['label'],
                'content' => $value['content'] ?? null,
                'disabled' => $value['disabled'] ?? false,
                'tabId' => isset($value['tabId']) ? DomId::required($value['tabId']) : null,
                'panelId' => isset($value['panelId']) ? DomId::required($value['panelId']) : null,
            ];
        }
        $hasEnabledItem = false;
        foreach ($items as $item) {
            if (!$item['disabled']) {
                $hasEnabledItem = true;
                break;
            }
        }
        if (!$hasEnabledItem) {
            throw new InvalidArgumentException('Tabs require at least one enabled item.');
        }
        return $items;
    }

    private function optionalString(mixed $value): ?string
    {
        if ($value === null || is_string($value)) return $value;
        throw new InvalidArgumentException('Component attribute [class] must be a string.');
    }

    private function itemSlotName(string $region, string $value): string
    {
        return $region . implode('', array_map(
            static fn (string $part): string => ucfirst($part),
            explode('-', $value),
        ));
    }
}
