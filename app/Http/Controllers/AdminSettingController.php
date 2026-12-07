<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'is_open' => ['required', 'in:0,1'],
        ]);

        $waClean = preg_replace('/\D+/', '', $validated['whatsapp_number']);

        StoreSetting::updateOrCreate(
            ['id' => 1],
            [
                'store_name' => $validated['store_name'],
                'tagline' => $validated['tagline'] ?? '',
                'whatsapp_number' => $waClean ?: '6281234567890',
                'address' => $validated['address'] ?? '',
                'opening_hours' => $validated['opening_hours'] ?? '',
                'is_open' => $validated['is_open'] === '1',
            ]
        );

        return redirect('/admin')->with('status', 'Pengaturan toko berhasil disimpan.');
    }
}
