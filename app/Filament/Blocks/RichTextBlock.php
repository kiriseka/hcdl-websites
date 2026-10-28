<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class RichTextBlock extends PageBlock
{
    public static function name(): string
    {
        return 'rich_text';
    }

    public static function label(): string
    {
        return 'Text';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedBars3BottomLeft;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Bilingual::make('body', fn (string $name) => Fields::richText($name), 'Text', required: true),
            Select::make('width')
                ->options(['narrow' => 'Narrow (easy reading)', 'wide' => 'Wide'])
                ->default('narrow')
                ->required(),
        ];
    }
}
