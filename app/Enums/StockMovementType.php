<?php

namespace App\Enums;

enum StockMovementType: string
{
    case ENTRADA = 'entrada';
    case SAIDA = 'saida';
    case AJUSTE = 'ajuste';

    public function label(): string
    {
        return match ($this) {
            self::ENTRADA => 'Entrada',
            self::SAIDA => 'Saida',
            self::AJUSTE => 'Ajuste',
        };
    }

    public function multiplier(): int
    {
        return match ($this) {
            self::ENTRADA => 1,
            self::SAIDA => -1,
            self::AJUSTE => 1,
        };
    }
}
