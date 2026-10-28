<?php

namespace App\Filament\Blocks;

use App\Filament\Forms\Bilingual;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Support\Icons\Heroicon;

class ContactBlock extends PageBlock
{
    public static function name(): string
    {
        return 'contact';
    }

    public static function label(): string
    {
        return 'Contact details & map';
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedMapPin;
    }

    public static function schema(): array
    {
        return [
            Bilingual::make('heading', fn (string $name) => TextInput::make($name)),
            Bilingual::make('intro', fn (string $name) => Textarea::make($name)->rows(2)),
            Toggle::make('show_map')->label('Show map (set the map link in Site Settings)')->default(true),
        ];
    }
}
