<?php

namespace App\Filament\Forms;

use App\Support\Localized;
use Closure;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Bilingual
{
    /**
     * One tab per site locale (한국어 | English), each holding the same field bound to "{name}.{locale}".
     *
     * When required, at least one of the languages must be filled in; the other falls back on the site.
     *
     * @param  Closure(string): Field  $field
     */
    public static function make(string $name, Closure $field, ?string $label = null, bool $required = false): Tabs
    {
        $label ??= Str::headline($name);
        $locales = Localized::locales();

        $tabs = [];

        foreach ($locales as $locale => $localeLabel) {
            $otherLocales = array_diff(array_keys($locales), [$locale]);

            $tabs[] = Tab::make($localeLabel)
                ->key("{$name}-{$locale}")
                ->schema([
                    $field("{$name}.{$locale}")
                        ->label($label)
                        // A server-side rule, not required(): the browser would otherwise refuse to submit
                        // while this locale's (possibly hidden) tab is empty, even with the other one filled.
                        ->when($required, fn (Field $field): Field => $field
                            ->requiredWithoutAll(array_map(fn (string $other): string => "{$name}.{$other}", $otherLocales))
                            ->validationMessages(['required_without_all' => 'Fill in the :attribute in at least one language.'])
                            ->markAsRequired()),
                ]);
        }

        return Tabs::make($label)
            ->key("{$name}-translations")
            ->tabs($tabs)
            ->columnSpanFull();
    }

    /**
     * A table search callback that matches any locale of the given translatable columns.
     *
     * @param  list<string>  $columns
     * @return Closure(Builder, string): Builder
     */
    public static function search(array $columns): Closure
    {
        return fn (Builder $query, string $search): Builder => $query->whereTranslationLike($columns, $search);
    }
}
