<?php

namespace App\Support;

use Illuminate\Support\Facades\App;

class Localized
{
    /**
     * The locales the site is published in, keyed by locale code.
     *
     * @return array<string, string>
     */
    public static function locales(): array
    {
        return config('app.supported_locales');
    }

    /**
     * Pick the value for the current locale from a {ko, en} array, falling back to any filled locale.
     *
     * @param  array<string, string|null>|string|null  $value
     */
    public static function pick(array|string|null $value, ?string $locale = null): ?string
    {
        if (! is_array($value)) {
            return filled($value) ? $value : null;
        }

        $locale ??= App::getLocale();

        foreach ([$locale, config('app.fallback_locale'), ...array_keys($value)] as $candidate) {
            if (filled($value[$candidate] ?? null)) {
                return $value[$candidate];
            }
        }

        return null;
    }
}
