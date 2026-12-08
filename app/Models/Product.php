<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'unit',
        'sell_unit',
        'package_detail',
        'variant_label',
        'usage_note',
        'price',
        'stock_status',
        'stock_qty',
        'rop_limit',
        'icon',
        'image_path',
        'description',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'price' => 'integer',
        'stock_qty' => 'integer',
        'rop_limit' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
