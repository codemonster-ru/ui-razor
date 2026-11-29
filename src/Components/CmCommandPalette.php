<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\CssValue;
use Codemonster\Ui\Support\CommandPaletteItems;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final class CmCommandPalette implements ComponentInterface
{
    public function __construct(private readonly EngineInterface $views) {}

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = $props->string('id');
        $title = $props->string('title');
        $commands = CommandPaletteItems::normalize($props->array('commands'));
        $open = $props->bool('open', $props->bool('default-open'));
        $query = $props->string('query', $props->string('default-query'));
        $filter = $props->bool('filter', true);
        $autoActivate = $props->bool('auto-activate', true);
        $closeOnSelect = $props->bool('close-on-select', true);
        $closeOnOverlay = $props->bool('close-on-overlay-click', true);
        $closeOnEscape = $props->bool('close-on-escape', true);
        $dividers = $props->bool('dividers', true);
        $maxHeight = $props->stringOrNumber('max-height');
        $policy = (new AttributeBag([
            'data-cm-command-palette-dividers' => $dividers ? null : 'false',
            'data-cm-command-palette-filter' => $filter ? null : 'false',
            'data-cm-command-palette-auto-activate' => $autoActivate ? null : 'false',
            'data-cm-command-palette-close-on-select' => $closeOnSelect ? null : 'false',
            'data-cm-command-palette-close-on-overlay-click' => $closeOnOverlay ? null : 'false',
            'data-cm-command-palette-close-on-escape' => $closeOnEscape ? null : 'false',
        ]))->render();
        $loading = $props->bool('loading');
        $placeholder = $props->string('placeholder', 'Search commands');
        $loadingText = $props->string('loading-text', 'Loading commands…');
        $idleText = $props->string('idle-text', 'Start typing to search.');
        $emptyText = $props->string('empty-text', 'No commands found.');
        $closeLabel = $props->string('close-label', 'Close');
        if (trim($id) === '' || trim($title) === '' || trim($placeholder) === '' || trim($loadingText) === ''
            || trim($idleText) === '' || trim($emptyText) === '' || trim($closeLabel) === '') {
            throw new InvalidArgumentException('CommandPalette text props must be non-empty strings.');
        }
        $activeAssigned = false;
        $visibleCount = 0;
        $renderCommands = [];
        foreach ($commands as $command) {
            $haystack = $command['label'] . ' ' . ($command['keywords'] ?? '');
            $visible = !$loading && (!$filter || trim($query) === '' || preg_match('/' . preg_quote(trim($query), '/') . '/iu', $haystack) === 1);
            $active = $autoActivate && $visible && !$command['disabled'] && !$activeAssigned;
            $activeAssigned = $activeAssigned || $active;
            $visibleCount += $visible ? 1 : 0;
            $slot = $this->commandSlotName($command['id']);
            $renderCommands[] = [
                ...$command,
                'visible' => $visible,
                'active' => $active,
                'content' => $context->hasSlot($slot) ? $context->slot($slot) : $command['label'],
            ];
        }
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())->add('cm-command-palette')->addWhen($open, 'cm-command-palette--open')
            ->add($this->optionalString($attributes->get('class')))->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.command-palette', [
            'id' => $id, 'title' => $title, 'commands' => $renderCommands, 'open' => $open, 'query' => $query,
            'loading' => $loading, 'placeholder' => $placeholder, 'closeLabel' => $closeLabel,
            'loadingContent' => $context->hasSlot('loading') ? $context->slot('loading') : $loadingText,
            'idleContent' => $context->hasSlot('idle') ? $context->slot('idle') : $idleText,
            'emptyContent' => $context->hasSlot('empty') ? $context->slot('empty') : $emptyText,
            'actions' => $context->hasSlot('actions') ? $context->slot('actions') : null,
            'footer' => $context->hasSlot('footer') ? $context->slot('footer') : null,
            'activeId' => $this->activeId($renderCommands),
            'idle' => !$loading && trim($query) === '' && $commands === [],
            'empty' => !$loading && trim($query) !== '' && $visibleCount === 0,
            'classes' => $classes,
            'policy' => $policy,
            'maxHeight' => $maxHeight === null ? null : CssValue::length($maxHeight),
            'attributes' => $attributes->without([
                'class', 'id', 'open', 'style', 'aria-labelledby', 'data-cm-controller',
                'data-cm-command-palette-dividers', 'data-cm-command-palette-filter', 'data-cm-command-palette-auto-activate',
                'data-cm-command-palette-close-on-select', 'data-cm-command-palette-close-on-overlay-click', 'data-cm-command-palette-close-on-escape',
                'data-cm-command-palette-state', 'data-cm-command-palette-loading',
            ])->render(),
        ]), "\r\n"));
    }

    /** @param list<array{id: string, label: string, keywords: ?string, disabled: bool, visible: bool, active: bool}> $commands */
    private function activeId(array $commands): ?string
    {
        foreach ($commands as $command) if ($command['active']) return $command['id'];
        return null;
    }

    private function optionalString(mixed $value): ?string
    {
        if ($value === null || is_string($value)) return $value;
        throw new InvalidArgumentException('Component attribute [class] must be a string.');
    }

    private function commandSlotName(string $id): string
    {
        return 'command' . implode('', array_map(
            static fn (string $part): string => ucfirst($part),
            explode('-', $id),
        ));
    }
}
