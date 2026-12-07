<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StoreSetting;

class LandingController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::first();

        $highlights = Product::with('category')
            ->where('stock_status', '!=', 'out_of_stock')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($p) {
                return [
                    'tag' => ($p->stock_status === 'preorder' ? 'Pre-Order' : 'Ready') . ' • ' . ($p->category?->name ?? 'Produk'),
                    'name' => $p->name,
                    'unit' => $p->sell_unit ?: $p->unit,
                    'desc' => $p->description ?: 'Sarana sembahyang berkualitas untuk kebutuhan harian maupun rahinan.',
                    'price' => $p->price,
                ];
            })
            ->values();

        return view('landing', compact('settings', 'highlights'));
    }
}
