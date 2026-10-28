<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Models\ResearchArea;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class ResearchAreasBlock extends PageBlock
{
    public static function name(): string
    {
        return 'research_areas';
    }

    public static function label(): string
    {
        return 'Research areas';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedLightBulb;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('eyebrow', fn (string $name) => TextInput::make($name), 'Small text above the heading'),
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Bilingual::make('intro', fn (string $name) => Textarea::make($name)->rows(2)),
        ];
    }

    public static function viewData(array $data): array
    {
        return [
            'data' => $data,
            'areas' => ResearchArea::query()->orderBy('sort')->get(),
        ];
    }
}
