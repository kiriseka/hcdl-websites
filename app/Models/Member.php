<?php

namespace App\Models;

use App\Enums\MemberStatus;
use App\Models\Concerns\AppendsToSortOrder;
use App\Models\Concerns\GeneratesSlug;
use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'user_id', 'member_group_id', 'status', 'slug', 'name', 'position', 'affiliation', 'photo', 'email', 'phone',
    'interests', 'sections', 'links', 'graduation_year', 'sort', 'is_visible',
])]
class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use AppendsToSortOrder, GeneratesSlug, HasFactory, HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name', 'position', 'affiliation', 'interests'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Every address in the email field, which may hold several separated by commas.
     *
     * @return list<string>
     */
    public function emailAddresses(): array
    {
        return preg_split('/[\s,;]+/', (string) $this->email, flags: PREG_SPLIT_NO_EMPTY);
    }

    protected function slugSourceAttribute(): string
    {
        return 'name';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<MemberGroup, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(MemberGroup::class, 'member_group_id');
    }

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => MemberStatus::class,
            'sections' => 'array',
            'links' => 'array',
            'is_visible' => 'boolean',
        ];
    }
}
