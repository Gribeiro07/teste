<?php

namespace App\Observers;

use App\Models\AccountReceivable;
use App\Models\Sale;

class SaleObserver
{
    /**
     * Ao criar uma venda com status pendente, gera automaticamente
     * uma conta a receber.
     */
    public function created(Sale $sale): void
    {
        if ($sale->status->value === 'pendente' && $sale->customer_id) {
            AccountReceivable::create([
                'customer_id' => $sale->customer_id,
                'sale_id' => $sale->id,
                'description' => "Venda #{$sale->id}",
                'amount' => $sale->total,
                'due_date' => now()->addDays(30),
                'status' => 'pendente',
                'category' => 'vendas',
                'user_id' => $sale->user_id,
            ]);
        }
    }
}
