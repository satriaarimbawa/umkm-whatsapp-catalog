<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        $validated['image_path'] = $this->handleUpload($request);

        Product::create($validated);

        return redirect('/admin')->with('status', 'Produk baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $validated = $this->validateProduct($request);

        if ($request->hasFile('image')) {
            $this->deleteOldImage($product->image_path);
            $validated['image_path'] = $this->handleUpload($request);
        }

        $product->update($validated);

        return redirect('/admin')->with('status', 'Perubahan produk berhasil disimpan.');
    }

    public function toggleStock(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'stock_status' => ['required', 'in:ready,preorder,out_of_stock'],
        ]);

        $product->update(['stock_status' => $validated['stock_status']]);

        return response()->json([
            'ok' => true,
            'id' => $product->id,
            'stock_status' => $product->stock_status,
        ]);
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $this->deleteOldImage($product->image_path);
        $product->delete();

        return response()->json(['ok' => true]);
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:100'],
            'sell_unit' => ['nullable', 'string', 'max:120'],
            'package_detail' => ['nullable', 'string', 'max:200'],
            'variant_label' => ['nullable', 'string', 'max:120'],
            'usage_note' => ['nullable', 'string', 'max:200'],
            'price' => ['required', 'integer', 'min:0'],
            'stock_status' => ['required', 'in:ready,preorder,out_of_stock'],
            'stock_qty' => ['nullable', 'integer', 'min:0'],
            'rop_limit' => ['nullable', 'integer', 'min:0'],
            'icon' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    private function handleUpload(Request $request): string
    {
        if (!$request->hasFile('image')) {
            return '';
        }

        $path = $request->file('image')->store('products', 'public');
        return '/storage/' . $path;
    }

    private function deleteOldImage(?string $imagePath): void
    {
        if (!$imagePath || !str_starts_with($imagePath, '/storage/')) {
            return;
        }
        $relative = substr($imagePath, strlen('/storage/'));
        Storage::disk('public')->delete($relative);
    }
}
