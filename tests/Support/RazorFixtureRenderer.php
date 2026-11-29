<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Support;

use Codemonster\Razor\Components\ComponentRegistry;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Razor\RazorEngine;
use Codemonster\Ui\UiComponentProvider;
use Codemonster\Ui\Support\Icons;
use Codemonster\View\Locator\DefaultLocator;
use RuntimeException;

final readonly class RazorFixtureRenderer
{
    private RazorEngine $engine;

    public function __construct(private string $directory)
    {
        foreach (['', '/views', '/cache', '/components'] as $path) {
            if (!is_dir($directory . $path) && !mkdir($directory . $path, 0700, true)) {
                throw new RuntimeException('Unable to create the fixture workspace.');
            }
        }

        $components = new ComponentRegistry();
        $components->register(UiComponentProvider::withCache($directory . '/components'));
        $this->engine = new RazorEngine(
            new DefaultLocator($directory . '/views'),
            cachePath: $directory . '/cache',
            components: $components,
        );
    }

    /**
     * The Vue fixtures use geometry objects and router descriptors. Razor consumes names of shipped
     * icons and final URLs. Identity is checked before each fixture geometry is mapped to its name.
     *
     * @param list<array<string, mixed>> $items
     * @return list<array<string, mixed>>
     */
    private function navigationItems(array $items): array
    {
        foreach ($items as &$item) {
            $geometry = $item['leadingIcon'] ?? null;
            if (is_array($geometry)) {
                foreach (Icons::names() as $name) {
                    $candidate = Icons::geometry($name);
                    if ($candidate !== null && array_intersect_key($candidate, $geometry) === $geometry) {
                        $item['leading-icon'] = $name;
                        break;
                    }
                }
                if (!isset($item['leading-icon'])) {
                    throw new RuntimeException('Fixture icon geometry is absent from the pinned icon package.');
                }
                unset($item['leadingIcon']);
            }
            $to = $item['to'] ?? null;
            if (is_string($to)) {
                $item['href'] = $to;
            } elseif (is_array($to) && is_string($to['path'] ?? null) && is_string($to['hash'] ?? '')) {
                $item['href'] = $to['path'] . ($to['hash'] ?? '');
            }
            unset($item['to']);
            if (isset($item['children'])) {
                /** @var list<array<string, mixed>> $children */
                $children = $item['children'];
                $item['children'] = $this->navigationItems($children);
            }
        }

        return $items;
    }

    private function tooltipTrigger(string $html, string $id): string
    {
        $id = htmlspecialchars($id . '-tooltip', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $result = preg_replace(
            '/^<button class="([^"]+)"([^>]*)>/',
            '<button class="$1 cm-tooltip__trigger"$2 data-cm-tooltip-custom-trigger aria-describedby="' . $id . '">',
            $html,
            1,
            $count,
        );
        if ($count !== 1 || $result === null) {
            throw new RuntimeException('Expected an authored button in the tooltip fixture.');
        }
        return $result;
    }

    public function render(string $slug, string $path): string
    {
        if (preg_match('/^[a-z][a-z0-9-]+$/D', $slug) !== 1) {
            throw new RuntimeException('Invalid fixture component name.');
        }
        $case = json_decode(CanonicalFixtures::read($path), true, flags: JSON_THROW_ON_ERROR);
        /** @var array{props: array<string,mixed>, attributes?: array<string,mixed>, slots: array<string,string>} $case */
        if ($slug === 'nav-menu' || $slug === 'menu-bar') {
            /** @var list<array<string, mixed>> $items */
            $items = $case['props']['items'];
            $case['props']['items'] = $this->navigationItems($items);
        }
        $values = [];
        $attributes = [];
        foreach ([...$case['props'], ...($case['attributes'] ?? [])] as $name => $value) {
            $attribute = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '-$0', $name));
            if (preg_match('/^[a-z][a-z0-9-]*$/D', $attribute) !== 1) {
                throw new RuntimeException('Invalid fixture prop name.');
            }
            $values[] = $value;
            $attributes[] = ':' . $attribute . '="$fixtureValues[' . (count($values) - 1) . ']"';
        }

        if ($slug === 'tooltip' && isset($case['slots']['default'])) {
            $id = $case['props']['id'] ?? null;
            if (!is_string($id)) {
                throw new RuntimeException('Expected a tooltip fixture identifier.');
            }
            $case['slots']['default'] = $this->tooltipTrigger($case['slots']['default'], $id);
        }

        $slots = '';
        $slotValues = [];
        foreach ($case['slots'] as $name => $html) {
            if (preg_match('/^[a-z][A-Za-z0-9]*$/D', $name) !== 1) {
                throw new RuntimeException('Invalid named fixture slot.');
            }
            $slotValues[] = RenderedHtml::fromTrustedString($html);
            $content = '{{ $fixtureSlots[' . (count($slotValues) - 1) . '] }}';
            $slots .= $name === 'default' ? $content : '<razor-slot name="' . $name . '">' . $content . '</razor-slot>';
        }

        $tag = 'cm-' . $slug;
        $start = '<' . $tag . ($attributes === [] ? '' : ' ' . implode(' ', $attributes));
        $template = $slots === '' ? $start . ' />' : $start . '>' . $slots . '</' . $tag . '>';
        file_put_contents($this->directory . '/views/case.razor.php', $template);

        return $this->engine->render('case', ['fixtureValues' => $values, 'fixtureSlots' => $slotValues]);
    }
}
