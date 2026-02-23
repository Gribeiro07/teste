<?php

namespace App\Enums;

enum AbcClassification: string
{
    case A = 'A';
    case B = 'B';
    case C = 'C';

    public function label(): string
    {
        return match ($this) {
            self::A => 'A - Alta Rotatividade',
            self::B => 'B - Media Rotatividade',
            self::C => 'C - Baixa Rotatividade',
        };
    }
}
