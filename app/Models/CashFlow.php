<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashFlow extends Model
{
    public $timestamps = false;

    protected $fillable = ['type', 'category', 'description', 'amount', 'date', 'reference_type', 'reference_id', 'user_id'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeEntradas($query)
    {
        return $query->where('type', 'entrada');
    }

    public function scopeSaidas($query)
    {
        return $query->where('type', 'saida');
    }

    public function scopePeriod($query, $start, $end)
    {
        return $query->whereBetween('date', [$start, $end]);
    }
}
