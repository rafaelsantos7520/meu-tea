<?php

namespace App\Services;

use App\Models\Child;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Cache;

class AppCache
{
    public const int DEFAULT_TTL_SECONDS = 120;

    public const int ARTICLES_TTL_SECONDS = 300;

    public static function childVersion(int $childId): int
    {
        return (int) Cache::rememberForever("v:child:{$childId}", static fn (): int => 1);
    }

    public static function invalidateChild(int $childId): void
    {
        Cache::forever("v:child:{$childId}", self::childVersion($childId) + 1);
    }

    public static function userVersion(int $userId): int
    {
        return (int) Cache::rememberForever("v:user:{$userId}", static fn (): int => 1);
    }

    public static function invalidateUser(int $userId): void
    {
        Cache::forever("v:user:{$userId}", self::userVersion($userId) + 1);
    }

    public static function invalidateArticles(): void
    {
        User::query()->pluck('id')->each(fn (int $id) => self::invalidateUser($id));
        Child::query()->pluck('id')->each(fn (int $id) => self::invalidateChild($id));
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function rememberChild(int $childId, string $suffix, Closure $callback, int $ttl = self::DEFAULT_TTL_SECONDS): mixed
    {
        $version = self::childVersion($childId);

        return Cache::remember("child:{$childId}:v{$version}:{$suffix}", $ttl, $callback);
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function rememberUser(int $userId, string $suffix, Closure $callback, int $ttl = self::DEFAULT_TTL_SECONDS): mixed
    {
        $version = self::userVersion($userId);

        return Cache::remember("user:{$userId}:v{$version}:{$suffix}", $ttl, $callback);
    }
}
