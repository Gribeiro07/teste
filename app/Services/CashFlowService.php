<?php

namespace App\Services;

use App\Models\CashFlow;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CashFlowService
{
    /**
     * Registra uma entrada no fluxo de caixa.
     */
    public function registerEntry(
        string $category,
        string $description,
        float $amount,
        Carbon $date,
        int $userId,
        ?string $referenceType = null,
        ?int $referenceId = null
    ): CashFlow {
        return CashFlow::create([
            'type' => 'entrada',
            'category' => $category,
            'description' => $description,
            'amount' => $amount,
            'date' => $date->toDateString(),
            'user_id' => $userId,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }

    /**
     * Registra uma saída no fluxo de caixa.
     */
    public function registerExit(
        string $category,
        string $description,
        float $amount,
        Carbon $date,
        int $userId,
        ?string $referenceType = null,
        ?int $referenceId = null
    ): CashFlow {
        return CashFlow::create([
            'type' => 'saida',
            'category' => $category,
            'description' => $description,
            'amount' => $amount,
            'date' => $date->toDateString(),
            'user_id' => $userId,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }

    /**
     * Resumo diário do fluxo de caixa para um período.
     */
    public function dailySummary(Carbon $start, Carbon $end): array
    {
        $entries = CashFlow::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->select(
                'date',
                DB::raw("SUM(CASE WHEN type = 'entrada' THEN amount ELSE 0 END) as entradas"),
                DB::raw("SUM(CASE WHEN type = 'saida' THEN amount ELSE 0 END) as saidas"),
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $balance = 0;

        return $entries->map(function ($entry) use (&$balance) {
            $saldo = $entry->entradas - $entry->saidas;
            $balance += $saldo;

            return [
                'date' => $entry->date,
                'entradas' => round((float) $entry->entradas, 2),
                'saidas' => round((float) $entry->saidas, 2),
                'saldo_dia' => round($saldo, 2),
                'saldo_acumulado' => round($balance, 2),
            ];
        })->toArray();
    }

    /**
     * Resumo por categoria para um período.
     */
    public function categoryBreakdown(Carbon $start, Carbon $end): array
    {
        return CashFlow::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->select(
                'type',
                'category',
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count'),
            )
            ->groupBy('type', 'category')
            ->orderBy('type')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }
}
