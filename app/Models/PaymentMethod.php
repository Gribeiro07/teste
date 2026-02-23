<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['name', 'fee_percentage', 'installments_max', 'active'];

    protected function casts(): array
    {
        return [
            'fee_percentage' => 'decimal:2',
            'installments_max' => 'integer',
            'active' => 'boolean',
        ];
    }
}
