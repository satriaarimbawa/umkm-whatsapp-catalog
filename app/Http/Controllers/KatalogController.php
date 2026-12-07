<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;

class KatalogController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::first();
        $categories = Category::orderBy('sort_order')->get();

        $products = Product::with('category')->latest()->get()
        ->map(function ($product) {
            return [
                'id' => $product->id,
                'category_name' => $product->category->name ?? 'Umum',
                'name' => $product->name,
                'unit' => $product->unit,
                'sell_unit' => $product->sell_unit,
                'package_detail' => $product->package_detail,
                'variant_label' => $product->variant_label,
                'usage_note' => $product->usage_note,
                'price' => $product->price,
                'stock_status' => $product->stock_status,
                'icon' => $product->icon,
                'image_path' => $product->image_path,
                'description' => $product->description,
            ];
        });

        return view('katalog.index', compact('settings', 'categories', 'products'));
    }
}
