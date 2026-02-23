<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['name' => 'Dinheiro', 'fee_percentage' => 0, 'installments_max' => 1],
            ['name' => 'PIX', 'fee_percentage' => 0, 'installments_max' => 1],
            ['name' => 'Cartao Debito', 'fee_percentage' => 1.50, 'installments_max' => 1],
            ['name' => 'Cartao Credito', 'fee_percentage' => 3.50, 'installments_max' => 12],
            ['name' => 'Boleto', 'fee_percentage' => 1.00, 'installments_max' => 1],
        ];

        foreach ($methods as $method) {
            PaymentMethod::firstOrCreate(
                ['name' => $method['name']],
                $method
            );
        }
    }
}
