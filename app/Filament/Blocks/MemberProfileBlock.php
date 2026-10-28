<?php

namespace App\Filament\Blocks;

use App\Models\Member;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;

class MemberProfileBlock extends PageBlock
{
    public static function name(): string
    {
        return 'member_profile';
    }

    public static function label(): string
    {
        return 'Member profile';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedIdentification;
    }

    public static function schema(): array
    {
        return [
            Select::make('member_id')
                ->label('Member')
                ->options(fn () => Member::query()->orderBy('sort')->get()->pluck('name', 'id'))
                ->searchable()
                ->required(),
        ];
    }

    public static function viewData(array $data): array
    {
        return [
            'data' => $data,
            'member' => Member::query()->visible()->with('group')->find($data['member_id'] ?? null),
        ];
    }
}
