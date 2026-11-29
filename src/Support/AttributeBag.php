<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use InvalidArgumentException;
use Stringable;

final readonly class AttributeBag implements Stringable
{
    private const BOOLEAN = [
        'autofocus', 'checked', 'disabled', 'hidden', 'inert', 'multiple', 'novalidate',
        'formnovalidate', 'open', 'readonly', 'required', 'reversed', 'selected',
    ];
    private const IDREF = [
        'aria-activedescendant', 'aria-controls', 'aria-describedby', 'aria-details',
        'aria-errormessage', 'aria-flowto', 'aria-labelledby', 'aria-owns', 'for', 'form',
    ];

    /** @param array<string, mixed> $attributes */
    public function __construct(private array $attributes)
    {
        foreach (array_keys($attributes) as $name) {
            if (preg_match('/^[a-z][a-z0-9_.:-]*$/D', $name) !== 1 || str_starts_with($name, 'on')
                || in_array($name, ['srcdoc', 'ping', 'attributionsrc', 'is', 'xmlns', 'xmlns:xlink'], true)) {
                throw new InvalidArgumentException("Unsafe HTML attribute name [{$name}].");
            }
        }
    }

    public function get(string $name, mixed $default = null): mixed
    {
        return array_key_exists($name, $this->attributes) ? $this->attributes[$name] : $default;
    }

    public function text(string $name): ?string
    {
        $value = $this->get($name);
        if ($value === null || is_string($value)) {
            return $value;
        }

        throw new InvalidArgumentException("Component attribute [{$name}] must be a string.");
    }

    /** @param list<string> $names */
    public function without(array $names): self
    {
        return new self(array_diff_key($this->attributes, array_fill_keys($names, true)));
    }

    public function render(): string
    {
        $html = '';

        foreach ($this->attributes as $name => $value) {
            if ($value === null) {
                continue;
            }

            if (in_array($name, self::BOOLEAN, true)) {
                if (!is_bool($value)) {
                    throw new InvalidArgumentException("HTML boolean attribute [{$name}] must be boolean.");
                }
                if ($value) {
                    $html .= ' ' . $name;
                }
                continue;
            }

            if (is_bool($value) && (str_starts_with($name, 'aria-') || str_starts_with($name, 'data-'))) {
                $value = $value ? 'true' : 'false';
            }

            if (!is_string($value) && !is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException(
                    "HTML attribute [{$name}] cannot render value of type [" . get_debug_type($value) . '].',
                );
            }

            $value = $this->validateValue($name, (string) $value);
            $html .= ' ' . $name . '="' . htmlspecialchars(
                (string) $value,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8',
            ) . '"';
        }

        return $html;
    }

    private function validateValue(string $name, string $value): string
    {
        return match (true) {
            $name === 'href' => Url::link($value) ?? '',
            in_array($name, ['src', 'action', 'formaction', 'poster', 'cite', 'longdesc'], true) => Url::resource($value) ?? '',
            $name === 'srcset' => Url::sourceSet($value),
            $name === 'style' => CssValue::forwardedStyle($value),
            $name === 'id' => DomId::required($value),
            in_array($name, self::IDREF, true) => DomId::references($value),
            $name === 'xlink:href' => throw new InvalidArgumentException('Unsupported forwarded SVG reference.'),
            default => $value,
        };
    }

    public function __toString(): string
    {
        return $this->render();
    }
}
