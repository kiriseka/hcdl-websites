<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MemberStatus: string implements HasLabel
{
    case Current = 'current';
    case Alumni = 'alumni';

    public function getLabel(): string
    {
        return match ($this) {
            self::Current => 'Current member',
            self::Alumni => 'Alumni',
        };
    }
}
