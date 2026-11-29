<?php

declare(strict_types=1);

namespace Codemonster\Ui\Layouts;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\PropBag;
use Codemonster\Ui\Support\StickyOffsets;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

/**
 * An application frame whose sidebar state is an attribute rather than a scoped slot, because PHP
 * has no scoped slots. The collapse control is marked rather than wired: an application tags its own
 * button and CmAppShellController listens for it.
 */
final class CmAppShell implements ComponentInterface
{
    private const VARIANTS = ['content', 'sidebar-content', 'sidebar-content-aside'];

    public function __construct(private readonly EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $layout = $props->oneOf('layout', self::VARIANTS, 'sidebar-content-aside');
        $sidebarCollapsed = $props->bool('sidebar-collapsed', $props->bool('default-sidebar-collapsed'));
        $contentPadded = $props->bool('content-padded', true);
        $stickyHeader = $props->bool('stickyHeader', false);
        $element = $props->oneOf('as', ['div', 'section', 'article'], 'div');
        $fill = $props->bool('fill-viewport');
        $stickySidebar = $props->bool('sticky-sidebar');
        $stickyAside = $props->bool('sticky-aside');
        $showSubheader = $props->bool('show-subheader', true);
        $showContentSubheader = $props->bool('show-content-subheader', true);
        $attributes = new AttributeBag($props->remaining());

        $header = $context->hasSlot('header') ? $context->slot('header') : null;
        $subheader = $showSubheader && $header !== null && $context->hasSlot('subheader') ? $context->slot('subheader') : null;
        $sidebar = $layout !== 'content' && $context->hasSlot('sidebar') ? $context->slot('sidebar') : null;
        $aside = $layout === 'sidebar-content-aside' && $context->hasSlot('aside') ? $context->slot('aside') : null;

        $classes = (new ClassBuilder())
            ->add('cm-app-shell')
            ->add("cm-app-shell--{$layout}")
            ->addWhen(!$fill, 'cm-app-shell--fit-content')
            ->addWhen(!$stickySidebar, 'cm-app-shell--sidebar-static')
            ->addWhen(!$stickyAside, 'cm-app-shell--aside-static')
            ->add($stickyHeader ? 'cm-app-shell--header-sticky' : 'cm-app-shell--header-static')
            ->add($this->optionalString($attributes->get('class')))
            ->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('layouts.app-shell', [
            'classes' => $classes,
            'element' => $element,
            'contentSubheader' => $showContentSubheader && $context->hasSlot('contentSubheader') ? $context->slot('contentSubheader') : null,
            'contentPadded' => $contentPadded,

            'style' => StickyOffsets::render($header !== null, $subheader !== null),
            'sidebarCollapsed' => $sidebarCollapsed ? 'true' : 'false',
            'header' => $header,
            'subheader' => $subheader,
            'sidebar' => $sidebar,
            'aside' => $aside,
            'footer' => $context->hasSlot('footer') ? $context->slot('footer') : null,
            'content' => $context->slot('default'),
            'attributes' => $attributes->without(['class', 'style', 'data-cm-controller', 'data-cm-sidebar-collapsed'])->render(),
        ]), "\r\n"));
    }

    private function optionalString(mixed $value): ?string
    {
        if ($value === null || is_string($value)) return $value;
        throw new InvalidArgumentException('Layout attribute [class] must be a string.');
    }
}
