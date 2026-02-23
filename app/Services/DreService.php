<?php

namespace App\Services;

use App\Models\AccountPayable;
use App\Models\CashFlow;
use App\Models\FixedCost;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DreService
{
    /**
     * Taxa padrão de imposto (Simples Nacional - faixa inicial).
     * Pode ser sobrescrita via config('erp.tax_rate').
     */
    private float $taxRate;

    /**
     * Valor mensal de depreciação (default 0 para pequenas empresas).
     */
    private float $depreciation;

    public function __construct()
    {
        $this->taxRate = (float) config('erp.tax_rate', 0.06);
        $this->depreciation = (float) config('erp.depreciation_monthly', 0);
    }

    /**
     * Gera o DRE completo para um período.
     *
     * @return array{
     *   periodo: array{inicio: string, fim: string},
     *   receita_bruta: float,
     *   deducoes: array{devolucoes: float, descontos: float, taxas_pagamento: float, total: float},
     *   receita_liquida: float,
     *   cmv: float,
     *   lucro_bruto: float,
     *   margem_bruta: float,
     *   despesas_operacionais: array{administrativas: float, vendas: float, outras: float, total: float},
     *   ebit: float,
     *   resultado_financeiro: array{receitas: float, despesas: float, saldo: float},
     *   resultado_antes_ir: float,
     *   ir_csll: float,
     *   resultado_liquido: float,
     *   margem_liquida: float,
     *   ebitda: float,
     *   margem_ebitda: float
     * }
     */
    public function generate(Carbon $startDate, Carbon $endDate): array
    {
        $receitaBruta = $this->calcReceitaBruta($startDate, $endDate);
        $deducoes = $this->calcDeducoes($startDate, $endDate);
        $receitaLiquida = $receitaBruta - $deducoes['total'];

        $cmv = $this->calcCMV($startDate, $endDate);
        $lucroBruto = $receitaLiquida - $cmv;

        $despesasOperacionais = $this->calcDespesasOperacionais($startDate, $endDate);
        $ebit = $lucroBruto - $despesasOperacionais['total'];

        $resultadoFinanceiro = $this->calcResultadoFinanceiro($startDate, $endDate);
        $resultadoAntesIr = $ebit + $resultadoFinanceiro['saldo'];

        $irCsll = $resultadoAntesIr > 0 ? round($resultadoAntesIr * $this->taxRate, 2) : 0;
        $resultadoLiquido = $resultadoAntesIr - $irCsll;

        $ebitda = $ebit + $this->depreciation;

        return [
            'periodo' => [
                'inicio' => $startDate->toDateString(),
                'fim' => $endDate->toDateString(),
            ],
            'receita_bruta' => round($receitaBruta, 2),
            'deducoes' => $deducoes,
            'receita_liquida' => round($receitaLiquida, 2),
            'cmv' => round($cmv, 2),
            'lucro_bruto' => round($lucroBruto, 2),
            'margem_bruta' => $receitaLiquida > 0
                ? round(($lucroBruto / $receitaLiquida) * 100, 2)
                : 0,
            'despesas_operacionais' => $despesasOperacionais,
            'ebit' => round($ebit, 2),
            'resultado_financeiro' => $resultadoFinanceiro,
            'resultado_antes_ir' => round($resultadoAntesIr, 2),
            'ir_csll' => round($irCsll, 2),
            'resultado_liquido' => round($resultadoLiquido, 2),
            'margem_liquida' => $receitaLiquida > 0
                ? round(($resultadoLiquido / $receitaLiquida) * 100, 2)
                : 0,
            'ebitda' => round($ebitda, 2),
            'margem_ebitda' => $receitaLiquida > 0
                ? round(($ebitda / $receitaLiquida) * 100, 2)
                : 0,
        ];
    }

    /**
     * Receita Bruta = soma dos subtotais de todos os itens vendidos (vendas concluídas).
     */
    private function calcReceitaBruta(Carbon $start, Carbon $end): float
    {
        return (float) SaleItem::whereHas('sale', function ($q) use ($start, $end) {
            $q->where('status', 'concluida')
              ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()]);
        })->sum('subtotal');
    }

    /**
     * Deduções da receita:
     * - Devoluções: vendas canceladas no período
     * - Descontos: soma dos descontos concedidos nas vendas
     * - Taxas de pagamento: fee do meio de pagamento aplicado sobre o total
     */
    private function calcDeducoes(Carbon $start, Carbon $end): array
    {
        $devolucoes = (float) Sale::where('status', 'cancelada')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->sum('total');

        $descontos = (float) Sale::where('status', 'concluida')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->sum('discount');

        $taxasPagamento = (float) DB::table('sales')
            ->join('payment_methods', 'sales.payment_method_id', '=', 'payment_methods.id')
            ->where('sales.status', 'concluida')
            ->whereBetween('sales.created_at', [$start->startOfDay(), $end->endOfDay()])
            ->selectRaw('SUM(sales.total * payment_methods.fee_percentage / 100) as total_fees')
            ->value('total_fees') ?? 0;

        $total = $devolucoes + $descontos + $taxasPagamento;

        return [
            'devolucoes' => round($devolucoes, 2),
            'descontos' => round($descontos, 2),
            'taxas_pagamento' => round($taxasPagamento, 2),
            'total' => round($total, 2),
        ];
    }

    /**
     * CMV = Custo das Mercadorias Vendidas
     * Soma de (unit_cost * quantity) de todos os itens vendidos no período.
     */
    private function calcCMV(Carbon $start, Carbon $end): float
    {
        return (float) SaleItem::whereHas('sale', function ($q) use ($start, $end) {
            $q->where('status', 'concluida')
              ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()]);
        })->selectRaw('SUM(unit_cost * quantity) as total_cmv')
          ->value('total_cmv') ?? 0;
    }

    /**
     * Despesas Operacionais:
     * - Administrativas: custos fixos mensais + contas a pagar (categoria 'administrativa') pagas no período
     * - Vendas: comissões dos vendedores sobre as vendas concluídas
     * - Outras: contas a pagar de outras categorias pagas no período
     */
    private function calcDespesasOperacionais(Carbon $start, Carbon $end): array
    {
        // Custos fixos (rateados proporcionalmente ao período)
        $diasPeriodo = $start->diffInDays($end) + 1;
        $diasMes = $start->daysInMonth;
        $rateioPeriodo = $diasPeriodo / $diasMes;

        $custosFixosMensais = (float) FixedCost::where('active', true)
            ->get()
            ->sum(fn ($c) => $c->monthlyAmount());

        $custosFixosRateados = $custosFixosMensais * $rateioPeriodo;

        // Contas a pagar - administrativas (pagas no período)
        $contasAdm = (float) AccountPayable::where('category', 'administrativa')
            ->where('status', 'pago')
            ->whereBetween('paid_at', [$start->toDateString(), $end->toDateString()])
            ->sum('paid_amount');

        $administrativas = $custosFixosRateados + $contasAdm;

        // Comissões sobre vendas
        $comissoes = (float) DB::table('sales')
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->where('sales.status', 'concluida')
            ->whereBetween('sales.created_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('users.commission_rate', '>', 0)
            ->selectRaw('SUM(sales.total * users.commission_rate / 100) as total_comissoes')
            ->value('total_comissoes') ?? 0;

        // Outras despesas (contas a pagar que não são administrativas)
        $outras = (float) AccountPayable::where('category', '!=', 'administrativa')
            ->where('status', 'pago')
            ->whereBetween('paid_at', [$start->toDateString(), $end->toDateString()])
            ->sum('paid_amount');

        $total = $administrativas + $comissoes + $outras;

        return [
            'administrativas' => round($administrativas, 2),
            'vendas' => round($comissoes, 2),
            'outras' => round($outras, 2),
            'total' => round($total, 2),
        ];
    }

    /**
     * Resultado Financeiro:
     * - Receitas financeiras: entradas do cash_flow categoria 'financeiro'
     * - Despesas financeiras: saídas do cash_flow categoria 'financeiro'
     */
    private function calcResultadoFinanceiro(Carbon $start, Carbon $end): array
    {
        $receitas = (float) CashFlow::where('type', 'entrada')
            ->where('category', 'financeiro')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');

        $despesas = (float) CashFlow::where('type', 'saida')
            ->where('category', 'financeiro')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');

        return [
            'receitas' => round($receitas, 2),
            'despesas' => round($despesas, 2),
            'saldo' => round($receitas - $despesas, 2),
        ];
    }

    /**
     * Calcula indicadores resumidos para o dashboard.
     */
    public function kpis(Carbon $startDate, Carbon $endDate): array
    {
        $dre = $this->generate($startDate, $endDate);

        $totalVendas = Sale::where('status', 'concluida')
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->count();

        $ticketMedio = $totalVendas > 0
            ? round($dre['receita_bruta'] / $totalVendas, 2)
            : 0;

        $inadimplencia = (float) DB::table('accounts_receivable')
            ->where('status', 'vencido')
            ->sum('amount');

        return [
            'faturamento' => $dre['receita_bruta'],
            'lucro_bruto' => $dre['lucro_bruto'],
            'margem_bruta' => $dre['margem_bruta'],
            'ebitda' => $dre['ebitda'],
            'margem_ebitda' => $dre['margem_ebitda'],
            'resultado_liquido' => $dre['resultado_liquido'],
            'margem_liquida' => $dre['margem_liquida'],
            'ticket_medio' => $ticketMedio,
            'total_vendas' => $totalVendas,
            'inadimplencia' => round($inadimplencia, 2),
        ];
    }
}
