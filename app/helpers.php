<?php

use App\Support\Localized;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('localized')) {
    /**
     * Pick the current-locale text from a {ko, en} array, falling back to any filled locale.
     *
     * @param  array<string, string|null>|string|null  $value
     */
    function localized(array|string|null $value): ?string
    {
        return Localized::pick($value);
    }
}

if (! function_exists('media_url')) {
    /**
     * The public URL of a file uploaded through the admin panel (or an absolute URL, unchanged).
     */
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::disk('public')->url($path);
    }
}
