<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\CssValue;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final readonly class CmSkeletonGate implements ComponentInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $ready = $props->bool('ready');
        $minimum = $props->stringOrNumber('min-height');
        $reserve = $props->stringOrNumber('reserve-height');
        $radius = $props->stringOrNumber('radius');
        $fade = $props->nullableNonNegativeInt('fade-duration', 220) ?? 220;
        $normalize = $props->bool('normalize-content-spacing');
        if ($props->bool('preserve-last-height')) {
            throw new InvalidArgumentException('SSR SkeletonGate does not measure previous layout height.');
        }
        $attributes = new AttributeBag($props->remaining());
        $styles = ['--cm-skeleton-gate-fade-duration: ' . $fade . 'ms'];
        if ($reserve !== null || $minimum !== null) {
            $styles[] = 'min-height: ' . CssValue::length($reserve ?? $minimum);
        }
        if ($radius !== null) {
            $styles[] = 'border-radius: ' . CssValue::length($radius);
        }
        $skeletonProps = $minimum === null ? [] : ['min-height' => $minimum];
        $skeleton = $context->hasSlot('skeleton')
            ? $context->slot('skeleton')
            : (new CmSkeleton($this->views))->render(new ComponentRenderContext($skeletonProps, []));

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.skeleton-gate', [
            'classes' => (new ClassBuilder())->add('cm-skeleton-gate', $attributes->text('class'))
                ->addWhen($normalize, 'cm-skeleton-gate--normalize-content-spacing')->value(),
            'attributes' => $attributes->without(['class', 'style', 'aria-busy'])->render(),
            'ready' => $ready,
            'style' => implode('; ', $styles),
            'content' => $context->slot('default'),
            'skeleton' => $skeleton,
        ])));
    }
}
