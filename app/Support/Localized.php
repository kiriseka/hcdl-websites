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
            return self::isBlank($value) ? null : $value;
        }

        $locale ??= App::getLocale();

        foreach ([$locale, config('app.fallback_locale'), ...array_keys($value)] as $candidate) {
            if (! self::isBlank($value[$candidate] ?? null)) {
                return $value[$candidate];
            }
        }

        return null;
    }

    /**
     * Whether a value has nothing to show: empty, or the "<p></p>" an untouched rich editor leaves behind.
     *
     * Also accepts a rich editor's document array (its state before it is converted to HTML).
     */
    public static function isBlank(mixed $value): bool
    {
        if (is_array($value)) {
            return collect($value['content'] ?? [])->every(
                fn (mixed $node): bool => is_array($node) && ($node['type'] ?? null) === 'paragraph' && blank($node['content'] ?? null),
            );
        }

        if (! is_string($value)) {
            return blank($value);
        }

        $text = html_entity_decode(strip_tags($value, ['img', 'iframe', 'video', 'hr']), ENT_QUOTES | ENT_HTML5);

        return blank(trim(str_replace("\u{A0}", ' ', $text)));
    }
}
