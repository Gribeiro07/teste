<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Enums\StockMovementType;
use App\Models\PurchaseOrder;
use App\Services\CashFlowService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function __construct(
        private StockService $stockService,
        private CashFlowService $cashFlowService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = PurchaseOrder::with(['supplier', 'user']);
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        return response()->json($query->latest()->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $total = 0;
            $items = [];
            foreach ($data['items'] as $item) {
                $subtotal = round($item['quantity'] * $item['unit_cost'], 2);
                $total += $subtotal;
                $items[] = array_merge($item, ['subtotal' => $subtotal]);
            }

            $order = PurchaseOrder::create([
                'supplier_id' => $data['supplier_id'],
                'user_id' => $request->user()->id,
                'status' => 'rascunho',
                'total' => $total,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }
            return $order;
        });

        return response()->json($order->load(['items.product', 'supplier']), 201);
    }

    public function show(PurchaseOrder $order): JsonResponse
    {
        return response()->json($order->load(['items.product', 'supplier', 'user']));
    }

    public function receive(PurchaseOrder $order, Request $request): JsonResponse
    {
        if (!in_array($order->status->value, ['enviada', 'rascunho'])) {
            return response()->json(['message' => 'Ordem nao pode ser recebida neste status.'], 422);
        }

        DB::transaction(function () use ($order, $request) {
            $order->update(['status' => 'recebida']);

            foreach ($order->items as $item) {
                $this->stockService->move(
                    $item->product_id, StockMovementType::ENTRADA,
                    $item->quantity, $request->user()->id,
                    $item->unit_cost, 'purchase_order', $order->id,
                );
            }

            $this->cashFlowService->registerExit(
                'compras', "OC #{$order->id} - {$order->supplier->name}",
                $order->total, Carbon::now(), $request->user()->id,
                'purchase_order', $order->id,
            );
        });

        return response()->json(['message' => 'Ordem recebida e estoque atualizado.']);
    }
}
