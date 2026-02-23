<?php

namespace App\Services;

use App\Models\FixedCost;
use App\Models\Product;

class PricingService
{
    /**
     * Margem mínima permitida (50% conforme regra de negócio).
     */
    private const MIN_MARGIN = 0.50;

    /**
     * Calcula o preço de venda ideal com base no custo e margem desejada.
     *
     * Fórmula: preço_venda = (custo_produto + rateio_fixo) / (1 - margem_desejada)
     *
     * @param float $costPrice Custo de compra do produto
     * @param float|null $desiredMargin Margem desejada (0.50 = 50%). Se null, usa mínima.
     * @return array{
     *   cost_price: float,
     *   fixed_cost_share: float,
     *   total_cost: float,
     *   desired_margin: float,
     *   sale_price: float,
     *   markup: float,
     *   profit_per_unit: float
     * }
     */
    public function calculate(float $costPrice, ?float $desiredMargin = null): array
    {
        $margin = $desiredMargin !== null
            ? max($desiredMargin, self::MIN_MARGIN)
            : self::MIN_MARGIN;

        $fixedCostShare = $this->getFixedCostSharePerProduct();
        $totalCost = $costPrice + $fixedCostShare;

        // Preço = Custo Total / (1 - Margem)
        $salePrice = $margin < 1
            ? round($totalCost / (1 - $margin), 2)
            : round($totalCost * 2, 2); // fallback se margem >= 100%

        $markup = $costPrice > 0
            ? round((($salePrice - $costPrice) / $costPrice) * 100, 2)
            : 0;

        $profitPerUnit = $salePrice - $totalCost;

        return [
            'cost_price' => round($costPrice, 2),
            'fixed_cost_share' => round($fixedCostShare, 2),
            'total_cost' => round($totalCost, 2),
            'desired_margin' => round($margin * 100, 2),
            'sale_price' => $salePrice,
            'markup' => $markup,
            'profit_per_unit' => round($profitPerUnit, 2),
        ];
    }

    /**
     * Aplica a precificação calculada diretamente no produto.
     */
    public function applyToProduct(Product $product, ?float $desiredMargin = null): Product
    {
        $pricing = $this->calculate((float) $product->cost_price, $desiredMargin);

        $product->update([
            'sale_price' => $pricing['sale_price'],
            'markup' => $pricing['markup'],
            'profit_margin' => $pricing['desired_margin'],
        ]);

        return $product->fresh();
    }

    /**
     * Recalcula preços de todos os produtos ativos.
     *
     * @return int Quantidade de produtos atualizados
     */
    public function recalculateAll(?float $desiredMargin = null): int
    {
        $count = 0;
        Product::where('active', true)
            ->where('cost_price', '>', 0)
            ->chunk(100, function ($products) use ($desiredMargin, &$count) {
                foreach ($products as $product) {
                    $this->applyToProduct($product, $desiredMargin);
                    $count++;
                }
            });

        return $count;
    }

    /**
     * Calcula o rateio de custos fixos mensais por produto ativo.
     * Total dos custos fixos mensais / número de produtos ativos.
     */
    private function getFixedCostSharePerProduct(): float
    {
        $totalFixedCosts = FixedCost::where('active', true)
            ->get()
            ->sum(fn ($cost) => $cost->monthlyAmount());

        $activeProducts = Product::where('active', true)->count();

        if ($activeProducts === 0) {
            return 0;
        }

        return round($totalFixedCosts / $activeProducts, 2);
    }

    /**
     * Simula precificação sem salvar (para preview no frontend).
     */
    public function simulate(float $costPrice, float $desiredMargin, ?float $customFixedShare = null): array
    {
        $margin = max($desiredMargin / 100, self::MIN_MARGIN);
        $fixedShare = $customFixedShare ?? $this->getFixedCostSharePerProduct();
        $totalCost = $costPrice + $fixedShare;

        $salePrice = $margin < 1
            ? round($totalCost / (1 - $margin), 2)
            : round($totalCost * 2, 2);

        return [
            'cost_price' => round($costPrice, 2),
            'fixed_cost_share' => round($fixedShare, 2),
            'total_cost' => round($totalCost, 2),
            'margin_percent' => round($margin * 100, 2),
            'sale_price' => $salePrice,
            'markup_percent' => $costPrice > 0
                ? round((($salePrice - $costPrice) / $costPrice) * 100, 2)
                : 0,
            'profit_per_unit' => round($salePrice - $totalCost, 2),
        ];
    }
}
