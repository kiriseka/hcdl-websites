<?php

namespace App\Models;

use App\Enums\MenuItemType;
use App\Models\Concerns\AppendsToSortOrder;
use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Spatie\Translatable\HasTranslations;

#[Fillable(['parent_id', 'label', 'type', 'page_id', 'url', 'open_in_new_tab', 'is_visible', 'sort'])]
class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use AppendsToSortOrder, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['label'];

    /**
     * The visible top-level items with their visible children, loaded once per request.
     *
     * @return Collection<int, MenuItem>
     */
    public static function tree(): Collection
    {
        return once(fn () => self::query()
            ->whereNull('parent_id')
            ->where('is_visible', true)
            ->with([
                'page:id,slug,is_published',
                'children' => fn (HasMany $query) => $query->where('is_visible', true)->with('page:id,slug,is_published'),
            ])
            ->orderBy('sort')
            ->get());
    }

    /**
     * The label of the dropdown that links to the given URL, used as the page banner's eyebrow.
     */
    public static function parentLabelFor(string $url): ?string
    {
        $url = rtrim($url, '/');

        foreach (self::tree() as $item) {
            if ($item->children->contains(fn (MenuItem $child): bool => rtrim((string) $child->href(), '/') === $url)) {
                return $item->label;
            }
        }

        return null;
    }

    /**
     * @return BelongsTo<MenuItem, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    /**
     * @return HasMany<MenuItem, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort');
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function href(): ?string
    {
        return match ($this->type) {
            MenuItemType::Page => $this->page?->is_published ? $this->page->url() : null,
            MenuItemType::Url => $this->url,
            MenuItemType::Group => $this->children->first()?->href(),
        };
    }

    /**
     * Whether this item, or one of its children, points at the current URL.
     */
    public function isActive(): bool
    {
        if ($this->type !== MenuItemType::Group && rtrim((string) $this->href(), '/') === rtrim(request()->url(), '/')) {
            return true;
        }

        return $this->children->contains(fn (MenuItem $child) => $child->isActive());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MenuItemType::class,
            'open_in_new_tab' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }
}
