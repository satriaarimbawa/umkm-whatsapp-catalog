<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderLog;
use App\Models\Product;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'delivery_method' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'note' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $verifiedItems = [];
        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['id']);
            if (!$product) {
                continue;
            }

            $qty = (int) $item['qty'];
            $subtotal = $product->price * $qty;
            $totalAmount += $subtotal;
            $verifiedItems[] = [
                'id' => $product->id,
                'name' => $product->name,
                'unit' => $product->unit,
                'price' => $product->price,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
        }
        
        $log = OrderLog::create([
            'customer_name' => $validated['customer_name'],
            'delivery_method' => $validated['delivery_method'],
            'address' => $validated['address'] ?? '',
            'note' => $validated['note'] ?? '',
            'items_json' => $verifiedItems,
            'total_amount' => $totalAmount,
        ]);
        return response()->json([
            'ok' => true,
            'order_id' => $log->id,
            'total_amount' => $totalAmount,
        ]);

}
}
