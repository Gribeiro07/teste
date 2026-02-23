<?php

namespace App\Observers;

use App\Models\AccountPayable;
use App\Models\AccountReceivable;

class AccountObserver
{
    /**
     * Marca contas vencidas automaticamente.
     * Este método pode ser chamado via scheduler diário.
     */
    public static function markOverdue(): void
    {
        AccountPayable::where('status', 'pendente')
            ->where('due_date', '<', now()->toDateString())
            ->update(['status' => 'vencido']);

        AccountReceivable::where('status', 'pendente')
            ->where('due_date', '<', now()->toDateString())
            ->update(['status' => 'vencido']);
    }
}
