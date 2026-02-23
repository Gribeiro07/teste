<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Enums\StockMovementType;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function movements(Request $request): JsonResponse
    {
        $query = StockMovement::with(['product', 'user']);
        if ($productId = $request->get('product_id')) {
            $query->where('product_id', $productId);
        }
        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }
        return response()->json($query->latest('created_at')->paginate(30));
    }

    public function adjust(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entrada,saida,ajuste',
            'quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $movement = $this->stockService->move(
            $data['product_id'], StockMovementType::from($data['type']),
            $data['quantity'], $request->user()->id,
            $data['unit_cost'] ?? 0, 'manual_adjustment', null, $data['notes'] ?? null,
        );
        return response()->json($movement->load(['product', 'user']), 201);
    }

    public function lowStock(): JsonResponse
    {
        return response()->json($this->stockService->getLowStockProducts());
    }

    public function recalculateAbc(): JsonResponse
    {
        $count = $this->stockService->recalculateAbcClassification();
        return response()->json(['message' => "Curva ABC recalculada. {$count} produtos atualizados."]);
    }
}
