<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case GERENTE = 'gerente';
    case CAIXA = 'caixa';
    case ESTOQUISTA = 'estoquista';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrador',
            self::GERENTE => 'Gerente',
            self::CAIXA => 'Caixa',
            self::ESTOQUISTA => 'Estoquista',
        };
    }

    public function permissions(): array
    {
        return match ($this) {
            self::ADMIN => ['*'],
            self::GERENTE => ['products.*', 'sales.*', 'stock.*', 'customers.*', 'reports.view', 'finance.view'],
            self::CAIXA => ['sales.create', 'sales.view', 'products.view', 'customers.view', 'customers.create'],
            self::ESTOQUISTA => ['stock.*', 'products.view', 'products.edit', 'purchases.*'],
        };
    }
}
