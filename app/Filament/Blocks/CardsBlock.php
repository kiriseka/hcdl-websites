<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class CardsBlock extends PageBlock
{
    public static function name(): string
    {
        return 'cards';
    }

    public static function label(): string
    {
        return 'Cards';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedSquares2x2;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Bilingual::make('intro', fn (string $name) => Textarea::make($name)->rows(2)),
            Select::make('columns')->options([2 => '2 per row', 3 => '3 per row', 4 => '4 per row'])->default(3)->required(),
            Repeater::make('items')
                ->label('Cards')
                ->schema([
                    Fields::image('image', 'blocks'),
                    Bilingual::make('title', fn (string $name) => TextInput::make($name), required: true),
                    Bilingual::make('text', fn (string $name) => Textarea::make($name)->rows(3)),
                    TextInput::make('url')->label('Link (optional)'),
                ])
                ->collapsible()
                ->cloneable()
                ->itemLabel(fn (array $state): ?string => localized($state['title'] ?? null)),
        ];
    }
}
