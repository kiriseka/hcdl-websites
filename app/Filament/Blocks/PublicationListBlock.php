<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Models\PublicationCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicationListBlock extends PageBlock
{
    public static function name(): string
    {
        return 'publication_list';
    }

    public static function label(): string
    {
        return 'Publications';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedBookOpen;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Select::make('categories')
                ->label('Only these categories')
                ->helperText('Leave empty to show every category.')
                ->multiple()
                ->options(fn () => PublicationCategory::query()->orderBy('sort')->get()->pluck('name', 'id')),
            Toggle::make('show_search')->label('Show search box and year filter')->default(true),
        ];
    }

    public static function viewData(array $data): array
    {
        $categories = PublicationCategory::query()
            ->when(filled($data['categories'] ?? null), fn (Builder $query) => $query->whereIn('id', $data['categories']))
            ->with(['publications' => fn (HasMany $query) => $query->where('is_visible', true)->ordered()])
            ->orderBy('sort')
            ->get()
            ->filter(fn (PublicationCategory $category): bool => $category->publications->isNotEmpty())
            ->values();

        $years = $categories
            ->flatMap(fn (PublicationCategory $category) => $category->publications->pluck('year'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return ['data' => $data, 'categories' => $categories, 'years' => $years];
    }
}
