<?php

namespace App\Enums;

enum AccountStatus: string
{
    case PENDENTE = 'pendente';
    case PAGO = 'pago';
    case RECEBIDO = 'recebido';
    case VENCIDO = 'vencido';
    case CANCELADO = 'cancelado';

    public function label(): string
    {
        return match ($this) {
            self::PENDENTE => 'Pendente',
            self::PAGO => 'Pago',
            self::RECEBIDO => 'Recebido',
            self::VENCIDO => 'Vencido',
            self::CANCELADO => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDENTE => 'yellow',
            self::PAGO, self::RECEBIDO => 'green',
            self::VENCIDO => 'red',
            self::CANCELADO => 'gray',
        };
    }
}
