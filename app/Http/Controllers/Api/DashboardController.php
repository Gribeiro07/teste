<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DreService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private DreService $dreService,
        private StockService $stockService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->get('start', now()->startOfMonth()));
        $end = Carbon::parse($request->get('end', now()));

        $kpis = $this->dreService->kpis($start, $end);
        $lowStock = $this->stockService->getLowStockProducts();

        return response()->json([
            'kpis' => $kpis,
            'low_stock_alerts' => $lowStock,
        ]);
    }
}
