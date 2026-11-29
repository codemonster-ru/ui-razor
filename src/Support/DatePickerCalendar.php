<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use DateTimeImmutable;
use IntlDateFormatter;
use InvalidArgumentException;

final class DatePickerCalendar
{
    public static function valid(string $value, string $precision, bool $time): bool
    {
        if ($value === '') {
            return true;
        }

        return match ($precision) {
            'year' => preg_match('/^[0-9]{4}$/D', $value) === 1 && (int) $value > 0,
            'month' => preg_match('/^[0-9]{4}-(?:0[1-9]|1[0-2])$/D', $value) === 1 && (int) substr($value, 0, 4) > 0,
            default => preg_match('/^(\d{4})-(\d{2})-(\d{2})' . ($time ? '(?:T(?:[01]\d|2[0-3]):[0-5]\d)?' : '') . '$/D', $value, $parts) === 1
                && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]),
        };
    }

    public static function display(string $value, string $precision, bool $time, ?string $format, ?string $locale): string
    {
        if ($precision === 'year') {
            return $value;
        }
        $date = new DateTimeImmutable($precision === 'month' ? $value . '-01' : $value);
        if ($format !== null) {
            return preg_replace_callback('/yyyy|yy|MM|M|dd|d|HH|H|mm|m/', static fn (array $part): string => $date->format(match ($part[0]) {
                'yyyy' => 'Y', 'yy' => 'y', 'MM' => 'm', 'M' => 'n', 'dd' => 'd', 'd' => 'j',
                'HH' => 'H', 'H' => 'G', 'mm' => 'i', default => '',
            }) ?: ($part[0] === 'm' ? (string) (int) $date->format('i') : ''), $format) ?? '';
        }
        if ($locale !== null && $locale !== 'en-US') {
            return self::formatLocale($date, $locale, $precision === 'month' ? 'MM/yy' : null, $time);
        }

        return $date->format($precision === 'month' ? 'm/y' : ($time ? 'm/d/y, g:i A' : 'm/d/y'));
    }

    /** @return list<string> */
    public static function weekdays(int $first, ?string $locale): array
    {
        $sunday = new DateTimeImmutable('2024-01-07');
        $labels = [];
        for ($i = 0; $i < 7; ++$i) {
            $day = $sunday->modify('+' . (($first + $i) % 7) . ' days');
            $labels[] = $locale === null || $locale === 'en-US' ? $day->format('D') : self::formatLocale($day, $locale, 'EEE');
        }

        return $labels;
    }

    private static function formatLocale(DateTimeImmutable $date, string $locale, ?string $pattern, bool $time = false): string
    {
        if (!class_exists(IntlDateFormatter::class) || preg_match('/^[a-zA-Z0-9-]{2,35}$/D', $locale) !== 1) {
            throw new InvalidArgumentException('Localized DatePicker rendering requires ext-intl and a locale identifier.');
        }
        $formatter = new IntlDateFormatter(
            $locale,
            IntlDateFormatter::SHORT,
            $time ? IntlDateFormatter::SHORT : IntlDateFormatter::NONE,
            $date->getTimezone(),
            pattern: $pattern,
        );
        $result = $formatter->format($date);
        if (!is_string($result)) {
            throw new InvalidArgumentException('DatePicker locale formatting failed.');
        }

        return $result;
    }
}
