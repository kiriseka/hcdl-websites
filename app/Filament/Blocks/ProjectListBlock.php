<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Models\ProjectGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectListBlock extends PageBlock
{
    public static function name(): string
    {
        return 'project_list';
    }

    public static function label(): string
    {
        return 'Research projects';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedBriefcase;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Select::make('groups')
                ->label('Only these periods')
                ->helperText('Leave empty to show every period.')
                ->multiple()
                ->options(fn () => ProjectGroup::query()->orderBy('sort')->get()->pluck('title', 'id')),
        ];
    }

    public static function viewData(array $data): array
    {
        $groups = ProjectGroup::query()
            ->when(filled($data['groups'] ?? null), fn (Builder $query) => $query->whereIn('id', $data['groups']))
            ->with(['projects' => fn (HasMany $query) => $query->where('is_visible', true)])
            ->orderBy('sort')
            ->get()
            ->filter(fn (ProjectGroup $group): bool => $group->projects->isNotEmpty());

        return ['data' => $data, 'groups' => $groups];
    }
}
