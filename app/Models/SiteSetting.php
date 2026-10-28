<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

#[Fillable(['data'])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    public const CACHE_KEY = 'site-settings';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * The single settings row, created on first use.
     */
    public static function current(): self
    {
        return self::query()->firstOrCreate([], ['data' => []]);
    }

    /**
     * Read a setting (dot notation) from the cached settings data.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $data = Cache::rememberForever(self::CACHE_KEY, fn () => self::current()->data ?? []);

        return Arr::get($data, $key, $default);
    }

    /**
     * Read a translatable setting in the current locale.
     */
    public static function text(string $key, ?string $default = null): ?string
    {
        return localized(self::get($key)) ?? $default;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }
}
