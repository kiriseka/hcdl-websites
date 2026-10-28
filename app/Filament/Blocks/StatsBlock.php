<?php

namespace App\Filament\Blocks;

use App\Enums\MemberStatus;
use App\Filament\Forms\Bilingual;
use App\Models\Member;
use App\Models\Project;
use App\Models\Publication;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class StatsBlock extends PageBlock
{
    public static function name(): string
    {
        return 'stats';
    }

    public static function label(): string
    {
        return 'Numbers';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedChartBar;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            CheckboxList::make('automatic')
                ->label('Counted automatically')
                ->options([
                    'publications' => 'Publications',
                    'projects' => 'Research projects',
                    'members' => 'Current members',
                    'alumni' => 'Alumni',
                ])
                ->default(['publications', 'projects', 'members', 'alumni'])
                ->columns(2),
            Repeater::make('extra')
                ->label('Extra numbers')
                ->schema([
                    TextInput::make('value')->required()->placeholder('20+'),
                    Bilingual::make('label', fn (string $name) => TextInput::make($name), required: true),
                ])
                ->collapsible()
                ->defaultItems(0)
                ->itemLabel(fn (array $state): ?string => $state['value'] ?? null),
        ];
    }

    public static function viewData(array $data): array
    {
        $counters = [
            'publications' => fn (): int => Publication::query()->where('is_visible', true)->count(),
            'projects' => fn (): int => Project::query()->where('is_visible', true)->count(),
            'members' => fn (): int => Member::query()->visible()->where('status', MemberStatus::Current)->count(),
            'alumni' => fn (): int => Member::query()->visible()->where('status', MemberStatus::Alumni)->count(),
        ];

        $stats = collect($data['automatic'] ?? [])
            ->filter(fn (string $key): bool => isset($counters[$key]))
            ->map(fn (string $key): array => ['value' => $counters[$key](), 'label' => __("site.stats.{$key}")])
            ->values();

        foreach ($data['extra'] ?? [] as $extra) {
            $stats->push(['value' => $extra['value'], 'label' => localized($extra['label'] ?? null)]);
        }

        return ['data' => $data, 'stats' => $stats];
    }
}
