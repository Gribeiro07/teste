<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case CONCLUIDA = 'concluida';
    case CANCELADA = 'cancelada';
    case PENDENTE = 'pendente';

    public function label(): string
    {
        return match ($this) {
            self::CONCLUIDA => 'Concluida',
            self::CANCELADA => 'Cancelada',
            self::PENDENTE => 'Pendente',
        };
    }
}
