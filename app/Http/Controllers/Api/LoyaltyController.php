<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\LoyaltyTransaction;
use App\Services\LoyaltyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    public function balance(Customer $customer): JsonResponse
    {
        return response()->json([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'points' => $customer->loyalty_points,
        ]);
    }

    public function history(Customer $customer): JsonResponse
    {
        return response()->json(
            LoyaltyTransaction::where('customer_id', $customer->id)->latest('created_at')->paginate(20)
        );
    }

    public function redeem(Request $request, Customer $customer): JsonResponse
    {
        $data = $request->validate([
            'points' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);
        $transaction = $this->loyaltyService->debit(
            $customer->id, $data['points'], $data['description'] ?? 'Resgate de pontos',
        );
        return response()->json($transaction);
    }
}
