<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;

class HeroBlock extends PageBlock
{
    public static function name(): string
    {
        return 'hero';
    }

    public static function label(): string
    {
        return 'Hero banner';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedSparkles;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('eyebrow', fn (string $name) => TextInput::make($name), 'Small text above the heading'),
            Bilingual::make('heading', fn (string $name) => TextInput::make($name), required: true),
            Bilingual::make('text', fn (string $name) => Textarea::make($name)->rows(3)),
            Grid::make(2)->schema([
                Fields::image('image', 'blocks')->label('Image (e.g. logo)'),
                Fields::image('background_image', 'blocks')->label('Background image'),
            ]),
            Repeater::make('buttons')
                ->schema([
                    Bilingual::make('label', fn (string $name) => TextInput::make($name), required: true),
                    Grid::make(2)->schema([
                        TextInput::make('url')->label('Link')->required()->placeholder('/about or https://…'),
                        Select::make('style')->options(['primary' => 'Filled', 'secondary' => 'Outline'])->default('primary')->required(),
                    ]),
                ])
                ->maxItems(3)
                ->collapsible()
                ->itemLabel(fn (array $state): ?string => localized($state['label'] ?? null))
                ->defaultItems(0),
        ];
    }
}
