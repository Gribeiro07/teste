<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccountPayable;
use App\Models\AccountReceivable;
use App\Services\CashFlowService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function __construct(private CashFlowService $cashFlowService) {}

    public function payableIndex(Request $request): JsonResponse
    {
        $query = AccountPayable::with('supplier');
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        return response()->json($query->orderBy('due_date')->paginate(20));
    }

    public function payableStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'supplier_id' => 'nullable|exists:suppliers,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'required|date',
            'category' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pendente';
        return response()->json(AccountPayable::create($data), 201);
    }

    public function payablePay(Request $request, AccountPayable $account): JsonResponse
    {
        $data = $request->validate(['paid_amount' => 'required|numeric|min:0.01']);

        $account->update([
            'status' => 'pago',
            'paid_at' => now()->toDateString(),
            'paid_amount' => $data['paid_amount'],
        ]);

        $this->cashFlowService->registerExit(
            $account->category, "Pgto: {$account->description}",
            $data['paid_amount'], Carbon::now(), $request->user()->id,
            'account_payable', $account->id,
        );
        return response()->json($account->fresh());
    }

    public function receivableIndex(Request $request): JsonResponse
    {
        $query = AccountReceivable::with('customer');
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        return response()->json($query->orderBy('due_date')->paginate(20));
    }

    public function receivableStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'required|date',
            'category' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pendente';
        return response()->json(AccountReceivable::create($data), 201);
    }

    public function receivableReceive(Request $request, AccountReceivable $account): JsonResponse
    {
        $data = $request->validate(['received_amount' => 'required|numeric|min:0.01']);

        $account->update([
            'status' => 'recebido',
            'received_at' => now()->toDateString(),
            'received_amount' => $data['received_amount'],
        ]);

        $this->cashFlowService->registerEntry(
            $account->category, "Receb: {$account->description}",
            $data['received_amount'], Carbon::now(), $request->user()->id,
            'account_receivable', $account->id,
        );
        return response()->json($account->fresh());
    }

    public function cashFlow(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->get('start', now()->startOfMonth()));
        $end = Carbon::parse($request->get('end', now()));
        return response()->json([
            'daily' => $this->cashFlowService->dailySummary($start, $end),
            'by_category' => $this->cashFlowService->categoryBreakdown($start, $end),
        ]);
    }
}
