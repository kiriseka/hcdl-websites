<?php

namespace App\Models;

use App\Models\Concerns\AppendsToSortOrder;
use Database\Factories\MemberGroupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['name', 'sort'])]
class MemberGroup extends Model
{
    /** @use HasFactory<MemberGroupFactory> */
    use AppendsToSortOrder, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name'];

    /**
     * @return HasMany<Member, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
