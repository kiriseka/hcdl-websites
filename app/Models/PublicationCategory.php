<?php

namespace App\Models;

use App\Models\Concerns\AppendsToSortOrder;
use Database\Factories\PublicationCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['name', 'sort'])]
class PublicationCategory extends Model
{
    /** @use HasFactory<PublicationCategoryFactory> */
    use AppendsToSortOrder, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name'];

    /**
     * @return HasMany<Publication, $this>
     */
    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}
