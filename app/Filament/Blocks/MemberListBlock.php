<?php

namespace App\Filament\Blocks;

use App\Enums\MemberStatus;
use App\Filament\Forms\Bilingual;
use App\Models\Member;
use App\Models\MemberGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class MemberListBlock extends PageBlock
{
    public static function name(): string
    {
        return 'member_list';
    }

    public static function label(): string
    {
        return 'Member list';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedUserGroup;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Select::make('status')
                ->options(MemberStatus::class)
                ->default(MemberStatus::Current->value)
                ->required(),
            Select::make('groups')
                ->label('Only these groups')
                ->helperText('Leave empty to show every group.')
                ->multiple()
                ->options(fn () => MemberGroup::query()->orderBy('sort')->get()->pluck('name', 'id')),
            Select::make('layout')
                ->options(['cards' => 'Cards with photos', 'detailed' => 'Detailed rows (education, thesis…)'])
                ->default('cards')
                ->required(),
            Toggle::make('group_headings')->label('Show group headings')->default(true),
        ];
    }

    public static function viewData(array $data): array
    {
        $members = Member::query()
            ->visible()
            ->with('group')
            ->where('status', $data['status'] ?? MemberStatus::Current->value)
            ->when(filled($data['groups'] ?? null), fn (Builder $query) => $query->whereIn('member_group_id', $data['groups']))
            ->orderBy('sort')
            ->get();

        $groups = $members
            ->groupBy(fn (Member $member): int => $member->member_group_id ?? 0)
            ->sortBy(fn ($members): int => $members->first()->group?->sort ?? PHP_INT_MAX);

        return ['data' => $data, 'groups' => $groups];
    }
}
