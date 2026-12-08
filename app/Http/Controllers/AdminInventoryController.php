<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminInventoryController extends Controller
{
    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'type' => ['required', 'in:in,out,adjustment'],
            'qty' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['type'] !== 'adjustment' && (int) $validated['qty'] < 1) {
            return back()->withErrors(['qty' => 'Jumlah barang masuk/keluar minimal 1.']);
        }

        DB::transaction(function () use ($validated) {
            $product = Product::findOrFail($validated['product_id']);
            $qty = (int) $validated['qty'];

            if ($validated['type'] === 'in') {
                $newBalance = $product->stock_qty + $qty;
            } elseif ($validated['type'] === 'out') {
                $newBalance = max(0, $product->stock_qty - $qty);
            } else {
                $newBalance = $qty;
            }

            $newStatus = $product->stock_status;
            if ($newBalance === 0) {
                $newStatus = 'out_of_stock';
            } elseif ($product->stock_status === 'out_of_stock' && $newBalance > 0) {
                $newStatus = 'ready';
            }

            $product->update([
                'stock_qty' => $newBalance,
                'stock_status' => $newStatus,
            ]);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $validated['type'],
                'qty' => $qty,
                'balance_after' => $newBalance,
                'note' => $validated['note'] ?: ($validated['type'] === 'in' ? 'Restok manual' : ($validated['type'] === 'out' ? 'Pengurangan manual' : 'Stock opname')),
            ]);
        });

        return redirect('/admin')->with('status', 'Mutasi stok berhasil dicatat.');
    }
}
