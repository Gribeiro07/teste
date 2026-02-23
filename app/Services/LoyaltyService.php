<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltyTransaction;
use Illuminate\Support\Facades\DB;

class LoyaltyService
{
    /**
     * Pontos ganhos a cada R$1 em compras.
     */
    private const POINTS_PER_REAL = 1;

    /**
     * Credita pontos para o cliente com base no valor da venda.
     */
    public function creditFromSale(int $customerId, int $saleId, float $saleTotal): LoyaltyTransaction
    {
        $points = (int) floor($saleTotal * self::POINTS_PER_REAL);

        return DB::transaction(function () use ($customerId, $saleId, $points) {
            $transaction = LoyaltyTransaction::create([
                'customer_id' => $customerId,
                'sale_id' => $saleId,
                'points' => $points,
                'type' => 'credito',
                'description' => "Pontos por compra #{$saleId}",
            ]);

            Customer::where('id', $customerId)->increment('loyalty_points', $points);

            return $transaction;
        });
    }

    /**
     * Debita pontos do cliente (resgate).
     */
    public function debit(int $customerId, int $points, string $description = 'Resgate de pontos'): LoyaltyTransaction
    {
        $customer = Customer::findOrFail($customerId);

        if ($customer->loyalty_points < $points) {
            throw new \InvalidArgumentException('Pontos insuficientes.');
        }

        return DB::transaction(function () use ($customerId, $points, $description) {
            $transaction = LoyaltyTransaction::create([
                'customer_id' => $customerId,
                'points' => $points,
                'type' => 'debito',
                'description' => $description,
            ]);

            Customer::where('id', $customerId)->decrement('loyalty_points', $points);

            return $transaction;
        });
    }
}
