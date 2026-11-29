<?php

declare(strict_types=1);

namespace Codemonster\Ui\Tests\Support;

use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\PropBag;
use Codemonster\Ui\Support\Url;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ComponentSupportTest extends TestCase
{
    public function testResolvesPropsSpelledTheWayARazorTemplateSpellsThem(): void
    {
        $props = new PropBag([
            'clear-label' => 'Clear frequency',
            'show-password-label' => 'Show secret',
            'data-analytics' => 'select',
        ]);

        self::assertSame('Clear frequency', $props->string('clearLabel', 'Clear selection'));
        self::assertSame('Show secret', $props->string('showPasswordLabel', 'Show password'));

        // A prop consumed under its attribute spelling must not reappear as a stray attribute.
        self::assertSame(['data-analytics' => 'select'], $props->remaining());
    }

    public function testConsumesValidatedPropsAndPreservesUnknownAttributes(): void
    {
        $props = new PropBag([
            'variant' => 'secondary',
            'disabled' => true,
            'href' => null,
            'data-id' => 'save',
        ]);

        self::assertSame('secondary', $props->oneOf('variant', ['primary', 'secondary'], 'primary'));
        self::assertTrue($props->bool('disabled'));
        self::assertNull($props->nullableString('href'));
        self::assertSame([], $props->array('items'));
        self::assertNull($props->nullableArray('open-items'));
        self::assertNull($props->stringOrNumber('min-height'));
        self::assertSame(2, $props->positiveInt('page', 2));
        self::assertSame(['data-id' => 'save'], $props->remaining());
    }

    public function testRejectsInvalidPropTypesAndFiniteValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('must be one of');

        (new PropBag(['variant' => 'unknown']))->oneOf('variant', ['primary', 'secondary'], 'primary');
    }

    public function testEscapesAttributesAndOmitsFalseyBooleanValues(): void
    {
        $attributes = new AttributeBag([
            'id' => 'save',
            'title' => '"quoted" <unsafe>',
            'disabled' => true,
            'hidden' => false,
            'empty' => null,
        ]);

        self::assertSame(
            ' id="save" title="&quot;quoted&quot; &lt;unsafe&gt;" disabled',
            $attributes->render(),
        );
        self::assertSame(' id="save" disabled', $attributes->without(['title'])->render());
    }

    public function testRejectsEventHandlerAttributeNames(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unsafe HTML attribute name');

        new AttributeBag(['onclick' => 'alert(1)']);
    }

    public function testSerializesAriaAndDataBooleansAsTokens(): void
    {
        self::assertSame(
            ' aria-expanded="false" data-active="true" aria-describedby="hint error"',
            (new AttributeBag(['aria-expanded' => false, 'data-active' => true, 'aria-describedby' => "hint   error"]))->render(),
        );
    }

    public function testValidatesLinkSchemesAndResourceDestinations(): void
    {
        foreach (['/projects', '../help', '/some%20folder', '?page=2', '#target', 'https://example.test/path', 'mailto:help@example.test', 'tel:+12025550112'] as $url) {
            self::assertSame($url, Url::link($url));
        }
        foreach (['ftp://example.test', 'ftp%3A//example.test', '//example.test', '/dir/%09asset', 'custom:value', "https://example.test/\n"] as $url) {
            try {
                Url::link($url);
                self::fail('Expected an invalid URL to be rejected.');
            } catch (InvalidArgumentException $error) {
                self::assertStringNotContainsString($url, $error->getMessage());
            }
        }
        self::assertSame('external noopener noreferrer', Url::linkRel('_BLANK', 'external opener'));
        self::assertSame('/photo.png 1x, /photo-large.png 2x', Url::sourceSet('/photo.png 1x, /photo-large.png 2x'));
    }

    public function testRejectsForwardedDocumentContextsAndUnboundedStyles(): void
    {
        $rejections = 0;
        foreach ([
            ['srcdoc' => 'text'],
            ['src' => 'ftp://example.test/photo.png'],
            ['formaction' => '//example.test'],
            ['style' => 'color: red'],
            ['id' => 'two words'],
        ] as $attributes) {
            try {
                (new AttributeBag($attributes))->render();
                self::fail('Expected unsafe attributes to be rejected.');
            } catch (InvalidArgumentException) {
                $rejections++;
            }
        }

        self::assertSame(5, $rejections);
    }

    public function testBuildsStableDeduplicatedClasses(): void
    {
        $classes = (new ClassBuilder())
            ->add('cm-button', 'cm-button--primary consumer cm-button')
            ->addWhen(true, 'active')
            ->addWhen(false, 'hidden');

        self::assertSame('cm-button cm-button--primary consumer active', $classes->value());
    }
}
