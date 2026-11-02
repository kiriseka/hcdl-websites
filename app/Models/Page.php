<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['title', 'slug', 'subtitle', 'content', 'show_banner', 'banner_image', 'meta_description', 'is_published'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use GeneratesSlug, HasFactory, HasTranslations;

    public const HOME_SLUG = 'home';

    /** @var list<string> */
    public array $translatable = ['title', 'subtitle', 'meta_description'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isHome(): bool
    {
        return $this->slug === self::HOME_SLUG;
    }

    public function url(): string
    {
        return $this->isHome() ? route('home') : route('pages.show', $this);
    }

    /**
     * @return HasMany<MenuItem, $this>
     */
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'show_banner' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
