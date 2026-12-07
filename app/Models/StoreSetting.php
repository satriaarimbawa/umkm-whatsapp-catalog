<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
        protected $fillable = [
        'store_name',
        'tagline',
        'whatsapp_number',
        'address',
        'opening_hours',
        'is_open',
    ];
    protected $casts = [
        'is_open' => 'boolean',
    ];
}
