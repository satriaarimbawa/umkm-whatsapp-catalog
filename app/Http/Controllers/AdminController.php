<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderLog;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StoreSetting;

class AdminController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::first();
        $categories = Category::orderBy('sort_order')->get();

        $products = Product::with('category')
            ->latest()
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'category_id' => $p->category_id,
                    'category_name' => $p->category?->name ?? 'Umum',
                    'name' => $p->name,
                    'unit' => $p->unit,
                    'sell_unit' => $p->sell_unit,
                    'package_detail' => $p->package_detail,
                    'variant_label' => $p->variant_label,
                    'usage_note' => $p->usage_note,
                    'price' => $p->price,
                    'stock_status' => $p->stock_status,
                    'stock_qty' => $p->stock_qty,
                    'rop_limit' => $p->rop_limit,
                    'icon' => $p->icon,
                    'image_path' => $p->image_path,
                    'description' => $p->description,
                ];
            });

        $orders = OrderLog::latest()->take(50)->get();

        $movements = StockMovement::with('product')
            ->latest()
            ->take(50)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'product_name' => $m->product?->name ?? 'Produk dihapus',
                    'type' => $m->type,
                    'qty' => $m->qty,
                    'balance_after' => $m->balance_after,
                    'note' => $m->note,
                    'created_at' => $m->created_at?->format('d M Y H:i'),
                ];
            });

        return view('admin.dashboard', compact('settings', 'categories', 'products', 'orders', 'movements'));
    }
}
