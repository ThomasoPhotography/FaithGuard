<?php
declare(strict_types=1);

namespace FaithGuard\Seo;

use InvalidArgumentException;

final class SiteUrls
{
    public static function baseUrl(array $config): string
    {
        $baseUrl = isset($config['app']['base_url']) && is_string($config['app']['base_url'])
            ? trim($config['app']['base_url'])
            : '';
        $parts = $baseUrl !== '' ? parse_url($baseUrl) : false;

        if (
            filter_var($baseUrl, FILTER_VALIDATE_URL) === false
            || !is_array($parts)
            || !isset($parts['scheme'], $parts['host'])
            || !in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['query'])
            || isset($parts['fragment'])
        ) {
            throw new InvalidArgumentException('A valid absolute app.base_url is required.');
        }

        return rtrim($baseUrl, '/');
    }

    public static function absolute(array $config, string $path): string
    {
        if ($path === '' || $path[0] !== '/' || strpos($path, '//') === 0) {
            throw new InvalidArgumentException('A site-relative path is required.');
        }

        return self::baseUrl($config) . $path;
    }
}
