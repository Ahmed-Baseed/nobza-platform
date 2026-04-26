<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['tenant_id', 'key', 'value', 'group'];

    /**
     * Get a setting value by key for a given tenant (or platform-level if null).
     */
    public static function get(string $key, mixed $default = null, ?int $tenantId = null): mixed
    {
        $settings = static::allCached($tenantId);
        return $settings[$key] ?? $default;
    }

    /**
     * Set a setting value.
     */
    public static function set(string $key, mixed $value, string $group = 'general', ?int $tenantId = null): void
    {
        static::updateOrCreate(
            ['key' => $key, 'tenant_id' => $tenantId],
            ['value' => $value, 'group' => $group]
        );
        Cache::forget(static::cacheKey($tenantId));
    }

    /**
     * Set multiple settings at once.
     */
    public static function setMany(array $settings, string $group = 'general', ?int $tenantId = null): void
    {
        foreach ($settings as $key => $value) {
            static::set($key, $value, $group, $tenantId);
        }
    }

    /**
     * Return all settings as a key => value array (cached for 1 hour).
     */
    public static function allCached(?int $tenantId = null): array
    {
        return Cache::remember(static::cacheKey($tenantId), 3600, function () use ($tenantId) {
            return static::where('tenant_id', $tenantId)->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Clear the settings cache.
     */
    public static function clearCache(?int $tenantId = null): void
    {
        Cache::forget(static::cacheKey($tenantId));
    }

    private static function cacheKey(?int $tenantId): string
    {
        return 'nobza_settings_' . ($tenantId ?? 'platform');
    }
}
