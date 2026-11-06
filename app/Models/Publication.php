<?php

namespace App\Models;

use App\Models\Concerns\AppendsToSortOrder;
use Database\Factories\PublicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'publication_category_id', 'year', 'authors', 'title', 'venue', 'volume', 'pages', 'location',
    'citation', 'link_url', 'file', 'sort', 'is_visible',
])]
class Publication extends Model
{
    /** @use HasFactory<PublicationFactory> */
    use AppendsToSortOrder, HasFactory;

    /**
     * @return BelongsTo<PublicationCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PublicationCategory::class, 'publication_category_id');
    }

    /**
     * Whether the reference is stored as separate parts (title, authors, venue) rather than one citation.
     */
    public function hasDetails(): bool
    {
        return filled($this->title);
    }

    /**
     * The lowercased text the public search filter matches against.
     */
    public function searchText(): string
    {
        $text = $this->hasDetails()
            ? implode(' ', array_filter([$this->authors, $this->title, $this->venue, $this->location]))
            : strip_tags((string) $this->citation);

        return Str::lower(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * Newest first; "sort" orders papers within the same year.
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('year')->orderBy('sort')->orderByDesc('id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }
}
