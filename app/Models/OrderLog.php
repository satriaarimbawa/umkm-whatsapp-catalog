<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderLog extends Model
{
    protected $fillable = [
        'customer_name',
        'delivery_method',
        'address',
        'note',
        'items_json',
        'total_amount',
        'status',
    ];
    protected $casts = [
        'items_json' => 'array',
        'total_amount' => 'integer',
    ];
}
