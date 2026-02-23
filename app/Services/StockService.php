<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Registra uma movimentação de estoque e atualiza o saldo do produto.
     */
    public function move(
        int $productId,
        StockMovementType $type,
        float $quantity,
        int $userId,
        float $unitCost = 0,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $notes = null
    ): StockMovement {
        return DB::transaction(function () use ($productId, $type, $quantity, $userId, $unitCost, $referenceType, $referenceId, $notes) {
            $movement = StockMovement::create([
                'product_id' => $productId,
                'type' => $type->value,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'user_id' => $userId,
                'notes' => $notes,
            ]);

            $delta = $quantity * $type->multiplier();
            Product::where('id', $productId)->increment('current_stock', $delta);

            return $movement;
        });
    }

    /**
     * Recalcula a classificação ABC de todos os produtos.
     * A = top 20% do valor de vendas (alta rotatividade)
     * B = próximos 30%
     * C = restante 50%
     */
    public function recalculateAbcClassification(): int
    {
        $products = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'concluida')
            ->where('sales.created_at', '>=', now()->subMonths(3))
            ->groupBy('sale_items.product_id')
            ->select('sale_items.product_id', DB::raw('SUM(sale_items.subtotal) as total_revenue'))
            ->orderByDesc('total_revenue')
            ->get();

        $totalRevenue = $products->sum('total_revenue');
        $cumulativeRevenue = 0;
        $updated = 0;

        foreach ($products as $product) {
            $cumulativeRevenue += $product->total_revenue;
            $percentage = $totalRevenue > 0 ? ($cumulativeRevenue / $totalRevenue) * 100 : 100;

            $classification = match (true) {
                $percentage <= 80 => 'A',
                $percentage <= 95 => 'B',
                default => 'C',
            };

            Product::where('id', $product->product_id)
                ->update(['abc_classification' => $classification]);
            $updated++;
        }

        // Produtos sem vendas = C
        Product::whereNotIn('id', $products->pluck('product_id'))
            ->update(['abc_classification' => 'C']);

        return $updated;
    }

    /**
     * Retorna produtos com estoque abaixo do mínimo.
     */
    public function getLowStockProducts()
    {
        return Product::where('active', true)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->orderBy('current_stock')
            ->get();
    }
}
