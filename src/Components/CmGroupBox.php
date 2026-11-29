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

final class CmGroupBox implements ComponentInterface
{
    private int $nextId = 0;

    public function __construct(private readonly EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $title = $props->nullableString('title');
        $title = $context->hasSlot('title') ? $context->slot('title') : $title;
        $collapsible = $props->bool('collapsible') && $title !== null && (string) $title !== '';
        $collapsed = $props->bool('collapsed', $props->bool('default-collapsed')) && $collapsible;
        $disabled = $props->bool('disabled');
        $attributes = new AttributeBag($props->remaining());
        $id = $attributes->text('id');
        $id = $id !== null ? DomId::required($id) : 'cm-group-box-v-' . $this->nextId++;
        $icon = null;
        if ($collapsible) {
            $icon = $context->hasSlot('toggleIcon') ? $context->slot('toggleIcon') :
                (new CmIcon($this->views))->render(new ComponentRenderContext([
                    'icon' => $collapsed ? 'chevronRight' : 'chevronDown', 'class' => 'cm-group-box__icon',
                ], []));
        }
        $classes = (new ClassBuilder())->add('cm-group-box', $attributes->text('class'))
            ->addWhen($title !== null, 'cm-group-box--titled')
            ->addWhen($collapsible, 'cm-group-box--collapsible')
            ->addWhen($collapsed, 'cm-group-box--collapsed')
            ->value();

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.group-box', [
            'classes' => $classes,
            'attributes' => $attributes->without(['class', 'disabled', 'data-cm-controller'])->render(),
            'title' => $title,
            'collapsible' => $collapsible,
            'collapsed' => $collapsed,
            'disabled' => $disabled,
            'triggerId' => $id . '-trigger',
            'contentId' => $id . '-content',
            'expanded' => $collapsed ? 'false' : 'true',
            'icon' => $icon,
            'content' => $context->slot('default'),
        ])));
    }
}
