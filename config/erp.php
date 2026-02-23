<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Taxa de Imposto (IR/CSLL) para cálculo do DRE
    |--------------------------------------------------------------------------
    | Alíquota padrão do Simples Nacional (faixa inicial ~6%).
    | Ajuste conforme o regime tributário da empresa.
    */
    'tax_rate' => env('ERP_TAX_RATE', 0.06),

    /*
    |--------------------------------------------------------------------------
    | Depreciação Mensal
    |--------------------------------------------------------------------------
    | Valor mensal de depreciação para cálculo do EBITDA.
    | Default 0 para microempresas que não controlam ativo imobilizado.
    */
    'depreciation_monthly' => env('ERP_DEPRECIATION_MONTHLY', 0),

    /*
    |--------------------------------------------------------------------------
    | Margem Mínima de Lucro
    |--------------------------------------------------------------------------
    | Margem mínima obrigatória para precificação (50% = 0.50).
    */
    'min_profit_margin' => env('ERP_MIN_MARGIN', 0.50),

    /*
    |--------------------------------------------------------------------------
    | Programa de Fidelidade
    |--------------------------------------------------------------------------
    */
    'loyalty_points_per_real' => env('ERP_LOYALTY_POINTS_PER_REAL', 1),
];
