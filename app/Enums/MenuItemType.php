<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MenuItemType: string implements HasLabel
{
    case Page = 'page';
    case Url = 'url';
    case Group = 'group';

    public function getLabel(): string
    {
        return match ($this) {
            self::Page => 'Link to a page',
            self::Url => 'Custom URL',
            self::Group => 'Dropdown heading only',
        };
    }
}
