<?php

namespace App\Enums;

enum SupportLevel: string
{
    case Level1 = 'level_1';
    case Level2 = 'level_2';
    case Level3 = 'level_3';

    public function label(): string
    {
        return match ($this) {
            self::Level1 => 'Nível 1 · Leve',
            self::Level2 => 'Nível 2 · Moderado',
            self::Level3 => 'Nível 3 · Substancial',
        };
    }
}
