<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use InvalidArgumentException;

final class DomId
{
    public static function required(string $value): string
    {
        if ($value === '' || preg_match('/[\x00-\x20\x7f]/u', $value) !== 0) {
            throw new InvalidArgumentException('Expected a non-empty HTML identifier without whitespace.');
        }

        return $value;
    }

    public static function references(string $value): string
    {
        $ids = preg_split('/[\t\n\f\r ]+/', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($ids === []) {
            throw new InvalidArgumentException('Expected at least one HTML identifier reference.');
        }

        return implode(' ', array_map(self::required(...), $ids));
    }
}
