<?php

namespace App\Http\Controllers;

use App\Models\OrderLog;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function confirm(int $id)
    {
        $order = OrderLog::findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json(['ok' => false, 'error' => 'Order sudah diproses sebelumnya.'], 422);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items_json ?? [] as $item) {
                $product = Product::find($item['id'] ?? 0);
                if (!$product) {
                    continue;
                }

                $qty = max(1, (int) ($item['qty'] ?? 1));
                $newQty = max(0, $product->stock_qty - $qty);
                $newStatus = $newQty === 0 ? 'out_of_stock' : $product->stock_status;

                $product->update([
                    'stock_qty' => $newQty,
                    'stock_status' => $newStatus,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'qty' => $qty,
                    'balance_after' => $newQty,
                    'note' => 'Order #' . $order->id . ' (' . $order->customer_name . ')',
                ]);
            }

            $order->update(['status' => 'confirmed']);
        });

        return response()->json(['ok' => true, 'status' => 'confirmed']);
    }

    public function cancel(int $id)
    {
        $order = OrderLog::findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json(['ok' => false, 'error' => 'Order sudah diproses sebelumnya.'], 422);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json(['ok' => true, 'status' => 'cancelled']);
    }
}
