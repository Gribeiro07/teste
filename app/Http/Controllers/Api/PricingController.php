<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\PricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function __construct(private PricingService $pricingService) {}

    public function simulate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cost_price' => 'required|numeric|min:0',
            'desired_margin' => 'required|numeric|min:0|max:99',
        ]);
        return response()->json($this->pricingService->simulate($data['cost_price'], $data['desired_margin']));
    }

    public function applyToProduct(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate(['desired_margin' => 'nullable|numeric|min:50|max:99']);
        $margin = isset($data['desired_margin']) ? $data['desired_margin'] / 100 : null;
        return response()->json($this->pricingService->applyToProduct($product, $margin));
    }

    public function recalculateAll(Request $request): JsonResponse
    {
        $data = $request->validate(['desired_margin' => 'nullable|numeric|min:50|max:99']);
        $margin = isset($data['desired_margin']) ? $data['desired_margin'] / 100 : null;
        $count = $this->pricingService->recalculateAll($margin);
        return response()->json(['message' => "{$count} produtos recalculados."]);
    }
}
