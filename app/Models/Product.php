<?php

namespace App\Models;

use App\Enums\AbcClassification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku', 'barcode', 'name', 'description', 'category_id', 'supplier_id',
        'cost_price', 'sale_price', 'markup', 'profit_margin',
        'min_stock', 'current_stock', 'unit', 'abc_classification', 'active',
    ];

    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'markup' => 'decimal:2',
            'profit_margin' => 'decimal:2',
            'min_stock' => 'decimal:3',
            'current_stock' => 'decimal:3',
            'abc_classification' => AbcClassification::class,
            'active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->min_stock;
    }
}
