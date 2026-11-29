<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use InvalidArgumentException;

final class Url
{
    public static function link(?string $url): ?string
    {
        return self::validate($url, ['http', 'https', 'mailto', 'tel']);
    }

    public static function resource(?string $url): ?string
    {
        return self::validate($url, ['http', 'https']);
    }

    public static function sourceSet(string $value): string
    {
        foreach (explode(',', $value) as $candidate) {
            if (preg_match('/^\s*(\S+)(?:\s+(?:[1-9][0-9]*w|(?:[0-9]+(?:\.[0-9]+)?)x))?\s*$/D', $candidate, $matches) !== 1) {
                throw new InvalidArgumentException('Invalid image source set.');
            }
            self::resource($matches[1]);
        }

        return $value;
    }

    public static function linkRel(?string $target, ?string $rel): ?string
    {
        if ($target === null || strcasecmp($target, '_blank') !== 0) {
            return $rel;
        }

        $tokens = preg_split('/\s+/', strtolower(trim($rel ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = array_filter($tokens, static fn (string $token): bool => $token !== 'opener');

        return implode(' ', array_unique([...$tokens, 'noopener', 'noreferrer']));
    }

    /** @param list<string> $schemes */
    private static function validate(?string $url, array $schemes): ?string
    {
        if ($url === null || $url === '') {
            return $url;
        }

        if (preg_match('/[\x00-\x20\x7f]/', $url) === 1 || str_contains($url, '\\')) {
            throw new InvalidArgumentException('URL contains an unsupported character.');
        }

        $scheme = self::scheme($url);
        $prefix = substr($url, 0, strcspn($url, '?#'));
        $decoded = html_entity_decode(rawurldecode($prefix), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if (str_starts_with($url, '//') || str_starts_with($decoded, '//')
            || preg_match('/[\x00-\x1f\x7f]/', $decoded) === 1
            || str_contains($decoded, '\\')
            || self::scheme($decoded) !== $scheme
            || ($scheme !== null && !in_array($scheme, $schemes, true))) {
            throw new InvalidArgumentException('URL does not use an allowed scheme.');
        }

        if ($scheme === 'http' || $scheme === 'https') {
            $parts = parse_url($url);
            if ($parts === false || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                throw new InvalidArgumentException('An HTTP(S) URL must identify a host.');
            }
        }

        return $url;
    }

    private static function scheme(string $url): ?string
    {
        return preg_match('/^([a-z][a-z0-9+.-]*):/i', $url, $parts) === 1 ? strtolower($parts[1]) : null;
    }
}
