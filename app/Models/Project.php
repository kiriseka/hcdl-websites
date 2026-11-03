<?php

namespace App\Models;

use App\Models\Concerns\AppendsToSortOrder;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['project_group_id', 'number', 'title', 'sponsor', 'logo', 'period', 'description', 'sort', 'is_visible'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use AppendsToSortOrder, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'sponsor', 'description'];

    /**
     * @return BelongsTo<ProjectGroup, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(ProjectGroup::class, 'project_group_id');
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
