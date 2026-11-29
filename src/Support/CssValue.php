<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use InvalidArgumentException;

final class CssValue
{
    private const LENGTH = '(?:0|(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:px|rem|em|ch|vw|vh|dvw|dvh|svw|svh|%))';

    public static function length(string|float|int $value): string
    {
        if (is_int($value) || is_float($value)) {
            $value = (string) $value . 'px';
        }

        $value = trim($value);
        if (preg_match('/^' . self::LENGTH . '$/D', $value) !== 1) {
            throw new InvalidArgumentException('Expected a non-negative CSS length.');
        }

        return $value;
    }

    public static function gridTrack(string $value): string
    {
        if (preg_match('/^minmax\(' . self::LENGTH . ',\s*' . self::LENGTH . '\)$/D', $value) === 1) {
            return $value;
        }

        return self::length($value);
    }

    public static function forwardedStyle(string $value): string
    {
        foreach (explode(';', rtrim(trim($value), ';')) as $declaration) {
            if ($declaration === '') {
                continue;
            }

            $parts = explode(':', $declaration, 2);
            if (count($parts) !== 2
                || preg_match('/^(?:(?:min-|max-)?(?:width|height|inline-size|block-size)|gap|row-gap|column-gap)$/D', trim($parts[0])) !== 1) {
                throw new InvalidArgumentException('Unsupported style attribute declaration.');
            }

            self::length($parts[1]);
        }

        return $value;
    }
}
