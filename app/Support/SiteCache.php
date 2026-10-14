<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;

class SiteCache
{
    public const TTL = 3600;

    private const GROUPS = [
        // table
        'master' => ['index', 'detail', 'checkout'],
    ];

    public static function remember(
        string $group,
        ?string $variant,
        Closure $callback,
        ?int $ttl = null
    ): mixed {
        return Cache::remember(
            self::key($group, $variant),
            $ttl ?? self::TTL,
            $callback
        );
    }

    public static function key(string $group, ?string $variant = null): string
    {
        self::assertGroup($group);

        if ($variant === null) {
            return "site.{$group}";
        }

        if (! in_array($variant, self::GROUPS[$group], true)) {
            throw new InvalidArgumentException(
                "Varian '{$variant}' tidak terdaftar di grup '{$group}'"
            );
        }

        return "site.{$group}.{$variant}";
    }

    public static function forget(string $group): void
    {
        self::assertGroup($group);

        self::forgetKeys($group);
        self::clearPageCache();
    }

    public static function forgetAll(): void
    {
        foreach (array_keys(self::GROUPS) as $group) {
            self::forgetKeys($group);
        }

        self::clearPageCache();
    }

    private static function forgetKeys(string $group): void
    {
        $variants = self::GROUPS[$group];

        if ($variants === []) {
            Cache::forget("site.{$group}");
            return;
        }

        foreach ($variants as $variant) {
            Cache::forget("site.{$group}.{$variant}");
        }
    }

    private static function assertGroup(string $group): void
    {
        if (! array_key_exists($group, self::GROUPS)) {
            throw new InvalidArgumentException(
                "Grup cache tidak dikenal: {$group}"
            );
        }
    }

    private static function clearPageCache(): void
    {
        $facade = \Spatie\ResponseCache\Facades\ResponseCache::class;

        if (class_exists($facade)) {
            $facade::clear();
        }
    }
}