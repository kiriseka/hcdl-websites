<?php

namespace App\Models;

use App\Models\Concerns\GeneratesSlug;
use Database\Factories\AlbumFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'title', 'description', 'event_date', 'cover', 'photos', 'is_published'])]
class Album extends Model
{
    /** @use HasFactory<AlbumFactory> */
    use GeneratesSlug, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function coverPath(): ?string
    {
        return $this->cover ?? ($this->photos[0] ?? null);
    }

    /**
     * Published albums, most recent event first.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderByDesc('event_date')->orderByDesc('id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'photos' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
