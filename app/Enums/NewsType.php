<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum NewsType: string implements HasColor, HasLabel
{
    case News = 'news';
    case Notice = 'notice';

    public function getLabel(): string
    {
        return __('site.news_types.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::News => 'info',
            self::Notice => 'warning',
        };
    }
}
