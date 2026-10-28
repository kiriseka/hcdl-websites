<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class CallToActionBlock extends PageBlock
{
    public static function name(): string
    {
        return 'call_to_action';
    }

    public static function label(): string
    {
        return 'Call to action';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedMegaphone;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name), required: true),
            Bilingual::make('text', fn (string $name) => Textarea::make($name)->rows(2)),
            Bilingual::make('button_label', fn (string $name) => TextInput::make($name), 'Button label'),
            TextInput::make('button_url')->label('Button link'),
        ];
    }
}
