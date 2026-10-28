<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class ImageTextBlock extends PageBlock
{
    public static function name(): string
    {
        return 'image_text';
    }

    public static function label(): string
    {
        return 'Image with text';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedNewspaper;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Bilingual::make('body', fn (string $name) => Fields::richText($name), 'Text'),
            Fields::image('image', 'blocks')->required(),
            Bilingual::make('image_alt', fn (string $name) => TextInput::make($name), 'Image description (for screen readers)'),
            Select::make('image_position')
                ->options(['left' => 'Image on the left', 'right' => 'Image on the right'])
                ->default('right')
                ->required(),
        ];
    }
}
