<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\Sale;
use App\Services\CashFlowService;
use App\Services\LoyaltyService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function __construct(
        private StockService $stockService,
        private CashFlowService $cashFlowService,
        private LoyaltyService $loyaltyService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Sale::with(['customer', 'user', 'paymentMethod']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($request->has('start') && $request->has('end')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start)->startOfDay(),
                Carbon::parse($request->end)->endOfDay(),
            ]);
        }
        return response()->json($query->latest()->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
        ]);

        $sale = DB::transaction(function () use ($data, $request) {
            $subtotal = 0;
            $itemsData = [];

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemDiscount = $item['discount'] ?? 0;
                $itemSubtotal = ($item['unit_price'] * $item['quantity']) - $itemDiscount;
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'unit_cost' => $product->cost_price,
                    'discount' => $itemDiscount,
                    'subtotal' => round($itemSubtotal, 2),
                ];
            }

            $discount = $data['discount'] ?? 0;
            $total = $subtotal - $discount;

            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'user_id' => $request->user()->id,
                'payment_method_id' => $data['payment_method_id'],
                'subtotal' => round($subtotal, 2),
                'discount' => round($discount, 2),
                'tax' => 0,
                'total' => round($total, 2),
                'status' => 'concluida',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                $sale->items()->create($itemData);
                $this->stockService->move(
                    $itemData['product_id'], StockMovementType::SAIDA,
                    $itemData['quantity'], $request->user()->id,
                    $itemData['unit_cost'], 'sale', $sale->id,
                );
            }

            $this->cashFlowService->registerEntry(
                'vendas', "Venda #{$sale->id}", $sale->total,
                Carbon::now(), $request->user()->id, 'sale', $sale->id,
            );

            if ($sale->customer_id) {
                $this->loyaltyService->creditFromSale($sale->customer_id, $sale->id, $sale->total);
            }

            return $sale;
        });

        return response()->json($sale->load(['items.product', 'customer', 'user', 'paymentMethod']), 201);
    }

    public function show(Sale $sale): JsonResponse
    {
        return response()->json($sale->load(['items.product', 'customer', 'user', 'paymentMethod']));
    }

    public function cancel(Sale $sale, Request $request): JsonResponse
    {
        if ($sale->status->value !== 'concluida') {
            return response()->json(['message' => 'Apenas vendas concluidas podem ser canceladas.'], 422);
        }

        DB::transaction(function () use ($sale, $request) {
            $sale->update(['status' => 'cancelada']);

            foreach ($sale->items as $item) {
                $this->stockService->move(
                    $item->product_id, StockMovementType::ENTRADA,
                    $item->quantity, $request->user()->id,
                    $item->unit_cost, 'sale_cancel', $sale->id, 'Estorno venda cancelada',
                );
            }

            $this->cashFlowService->registerExit(
                'estorno', "Estorno Venda #{$sale->id}", $sale->total,
                Carbon::now(), $request->user()->id, 'sale_cancel', $sale->id,
            );
        });

        return response()->json(['message' => 'Venda cancelada com sucesso.']);
    }
}
