<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderLog;
use App\Models\Product;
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

        return view('admin.dashboard', compact('settings', 'categories', 'products', 'orders'));
    }
}
