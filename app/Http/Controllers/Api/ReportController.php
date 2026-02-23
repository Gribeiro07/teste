<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DreService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private DreService $dreService) {}

    public function dre(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->get('start', now()->startOfMonth()));
        $end = Carbon::parse($request->get('end', now()));
        return response()->json($this->dreService->generate($start, $end));
    }

    public function kpis(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->get('start', now()->startOfMonth()));
        $end = Carbon::parse($request->get('end', now()));
        return response()->json($this->dreService->kpis($start, $end));
    }
}
