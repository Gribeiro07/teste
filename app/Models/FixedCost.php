<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixedCost extends Model
{
    protected $fillable = ['description', 'amount', 'recurrence', 'active'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function monthlyAmount(): float
    {
        return $this->recurrence === 'anual'
            ? round($this->amount / 12, 2)
            : (float) $this->amount;
    }
}
