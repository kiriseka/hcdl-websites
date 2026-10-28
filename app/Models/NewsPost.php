<?php

namespace App\Models;

use App\Enums\NewsType;
use App\Models\Concerns\GeneratesSlug;
use Database\Factories\NewsPostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'type', 'title', 'excerpt', 'body', 'cover', 'published_at', 'is_pinned', 'is_published', 'author_id'])]
class NewsPost extends Model
{
    /** @use HasFactory<NewsPostFactory> */
    use GeneratesSlug, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'excerpt', 'body'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Published posts whose publish date has arrived, pinned first, newest first.
     */
    #[Scope]
    protected function live(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => NewsType::class,
            'published_at' => 'datetime',
            'is_pinned' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
