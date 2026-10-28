<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Fills an empty "slug" from the record's title (English first, then Korean) and keeps it unique.
 */
trait GeneratesSlug
{
    public static function bootGeneratesSlug(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug)) {
                $model->slug = $model->uniqueSlug();
            }
        });
    }

    /**
     * The translatable attribute the slug is generated from.
     */
    protected function slugSourceAttribute(): string
    {
        return 'title';
    }

    protected function uniqueSlug(): string
    {
        $translations = $this->getTranslations($this->slugSourceAttribute());

        $base = Str::slug($translations['en'] ?? '') ?: Str::slug($translations['ko'] ?? '') ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
