<?php

namespace App\Enums;

enum OrderStatus: string
{
    case RASCUNHO = 'rascunho';
    case ENVIADA = 'enviada';
    case RECEBIDA = 'recebida';
    case CANCELADA = 'cancelada';

    public function label(): string
    {
        return match ($this) {
            self::RASCUNHO => 'Rascunho',
            self::ENVIADA => 'Enviada',
            self::RECEBIDA => 'Recebida',
            self::CANCELADA => 'Cancelada',
        };
    }
}
