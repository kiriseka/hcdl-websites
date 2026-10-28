<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use App\Filament\Forms\Fields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class ImageBlock extends PageBlock
{
    public static function name(): string
    {
        return 'image';
    }

    public static function label(): string
    {
        return 'Image';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedPhoto;
    }

    public static function schema(): array
    {
        return [
            Fields::image('image', 'blocks')->required(),
            Bilingual::make('caption', fn (string $name) => TextInput::make($name)),
            Select::make('width')
                ->options(['narrow' => 'Narrow', 'wide' => 'Wide', 'full' => 'Full width'])
                ->default('wide')
                ->required(),
        ];
    }
}
