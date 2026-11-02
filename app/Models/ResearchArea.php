<?php

namespace App\Models;

use App\Models\Concerns\AppendsToSortOrder;
use Database\Factories\ResearchAreaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['title', 'description', 'image', 'sort'])]
class ResearchArea extends Model
{
    /** @use HasFactory<ResearchAreaFactory> */
    use AppendsToSortOrder, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'description'];
}
