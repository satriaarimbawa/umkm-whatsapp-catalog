@extends('layouts.app')

@section('title', 'Panel Admin UMKM — Sari Dharma')
@section('body_class', 'bg-slate-50 text-slate-800 min-h-screen')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<style>
    @media print {
        body { background: #fff !important; }
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        .print-clean { border: none !important; box-shadow: none !important; padding: 0 !important; }
    }
</style>
@endpush

@php
    $storeSettings = $settings ?? [
        'store_name' => 'Sari Dharma',
        'tagline' => 'Dupa & Sarana Sembahyang Hindu',
        'whatsapp_number' => '6281234567890',
        'address' => 'Denpasar, Bali',
        'opening_hours' => '07.00 – 21.00 WITA',
        'is_open' => true,
    ];
    $categoryList = $categories ?? [
        ['id' => 1, 'name' => 'Dupa & Kemenyan'],
        ['id' => 2, 'name' => 'Bokor & Dulang'],
        ['id' => 3, 'name' => 'Pelengkap Sembahyang'],
    ];
    $productList = $products ?? [
        ['id' => 1, 'category_id' => 1, 'category_name' => 'Dupa & Kemenyan', 'name' => 'Dupa Harum Cendana', 'unit' => '1 Bal (800g)', 'variant_label' => 'Aroma Cendana Asli', 'price' => 60000, 'stock_status' => 'ready', 'icon' => '🪔', 'description' => 'Dupa batang abu dingin, wangi tahan lama.'],
        ['id' => 2, 'category_id' => 2, 'category_name' => 'Bokor & Dulang', 'name' => 'Bokor Kuningan Ukir Bali', 'unit' => 'Diameter 25 cm', 'variant_label' => 'Ukuran Sedang', 'price' => 185000, 'stock_status' => 'ready', 'icon' => '🥣', 'description' => 'Bahan kuningan tebal dengan ukiran khas Bali.'],
        ['id' => 3, 'category_id' => 2, 'category_name' => 'Bokor & Dulang', 'name' => 'Dulang Fiber Ukir Emas', 'unit' => 'Diameter 35 cm', 'variant_label' => 'Motif Bali Klasik', 'price' => 140000, 'stock_status' => 'preorder', 'icon' => '🍽️', 'description' => 'Ringan namun kokoh untuk banten.'],
    ];
    $orderList = $orders ?? [];
    $movementList = $movements ?? [];
@endphp

@section('content')
<div x-data="adminApp(@js($storeSettings), @js($categoryList), @js($productList), @js($orderList), @js($movementList))" class="max-w-4xl mx-auto px-4 py-5 pb-14">
    {{-- Topbar --}}
    <header class="no-print bg-white border border-slate-200 rounded-2xl p-4 mb-4 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-base font-bold text-terracotta">Panel Admin UMKM — Sari Dharma</h1>
            <p class="text-xs text-slate-500">Frontend siap dihubungkan ke Controller & Model Laravel saat Live</p>
        </div>
        <div class="flex flex-wrap gap-2 items-center">
            <a href="{{ url('/katalog') }}" target="_blank" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">Lihat Katalog ↗</a>
            <button type="button" @click="openModal()" class="px-3.5 py-2 rounded-xl bg-terracotta text-white text-xs font-bold">+ Tambah Produk</button>
            <form method="POST" action="{{ url('/admin/logout') }}">
                @csrf
                <button type="submit" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Keluar</button>
            </form>
        </div>
    </header>

    @if (session('status'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl px-4 py-3 mb-4">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Stats --}}
    <section class="no-print grid grid-cols-2 sm:grid-cols-5 gap-3 mb-4">
        <div class="bg-white border border-slate-200 rounded-xl p-3.5">
            <span class="text-xs text-slate-500">Total Produk</span>
            <strong class="block text-xl mt-0.5" x-text="products.length"></strong>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-3.5">
            <span class="text-xs text-slate-500">Ready</span>
            <strong class="block text-xl mt-0.5 text-green-700" x-text="countByStatus('ready')"></strong>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-3.5">
            <span class="text-xs text-slate-500">Pre-Order</span>
            <strong class="block text-xl mt-0.5 text-amber-600" x-text="countByStatus('preorder')"></strong>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-3.5">
            <span class="text-xs text-slate-500">Habis</span>
            <strong class="block text-xl mt-0.5 text-red-700" x-text="countByStatus('out_of_stock')"></strong>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 col-span-2 sm:col-span-1">
            <span class="text-xs text-amber-800 font-semibold">Perlu Restok (ROP)</span>
            <strong class="block text-xl mt-0.5 text-amber-900" x-text="countRopAlerts()"></strong>
        </div>
    </section>

    {{-- Tabs --}}
    <div class="no-print flex gap-2 mb-4 flex-wrap">
        <button type="button" @click="tab = 'products'" :class="tab === 'products' ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-slate-700 border-slate-200'" class="px-4 py-2 rounded-xl border text-xs font-bold">Produk & Stok</button>
        <button type="button" @click="tab = 'categories'" :class="tab === 'categories' ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-slate-700 border-slate-200'" class="px-4 py-2 rounded-xl border text-xs font-bold">Kategori</button>
        <button type="button" @click="tab = 'inventory'" :class="tab === 'inventory' ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-slate-700 border-slate-200'" class="px-4 py-2 rounded-xl border text-xs font-bold">Inventory & Mutasi</button>
        <button type="button" @click="tab = 'reports'; loadReport()" :class="tab === 'reports' ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-slate-700 border-slate-200'" class="px-4 py-2 rounded-xl border text-xs font-bold">Laporan & Grafik</button>
        <button type="button" @click="tab = 'settings'" :class="tab === 'settings' ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-slate-700 border-slate-200'" class="px-4 py-2 rounded-xl border text-xs font-bold">Pengaturan Toko</button>
        <button type="button" @click="tab = 'orders'" :class="tab === 'orders' ? 'bg-terracotta text-white border-terracotta' : 'bg-white text-slate-700 border-slate-200'" class="px-4 py-2 rounded-xl border text-xs font-bold">Riwayat Order WA</button>
    </div>

    {{-- Tab Produk & 1-Klik Toggle Stok --}}
    <section x-show="tab === 'products'" class="bg-white border border-slate-200 rounded-2xl p-4 divide-y divide-slate-100">
        <template x-for="p in products" :key="p.id">
            <div class="py-3 first:pt-0 last:pb-0 flex flex-wrap justify-between items-center gap-3">
                <div class="min-w-[220px] flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-bold text-sm text-slate-800" x-text="(p.icon || '🪔') + ' ' + p.name"></span>
                        <span
                            x-show="Number(p.stock_qty ?? 0) <= Number(p.rop_limit ?? 0)"
                            class="text-[10.5px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300"
                        >
                            Perlu Restok (ROP)
                        </span>
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5" x-text="p.category_name + ' • ' + p.unit + ' • ' + formatRp(p.price) + ' • Stok: ' + (p.stock_qty ?? 0) + ' (ROP: ' + (p.rop_limit ?? 5) + ')'"></div>
                </div>

                <div class="flex gap-1">
                    <button type="button" @click="toggleStock(p, 'ready')" :class="p.stock_status === 'ready' ? 'bg-green-100 text-green-800 border-green-700' : 'bg-slate-50 text-slate-500 border-slate-200'" class="px-2.5 py-1 rounded-lg border text-[11px] font-bold">Ready</button>
                    <button type="button" @click="toggleStock(p, 'preorder')" :class="p.stock_status === 'preorder' ? 'bg-amber-100 text-amber-800 border-amber-600' : 'bg-slate-50 text-slate-500 border-slate-200'" class="px-2.5 py-1 rounded-lg border text-[11px] font-bold">PO</button>
                    <button type="button" @click="toggleStock(p, 'out_of_stock')" :class="p.stock_status === 'out_of_stock' ? 'bg-red-100 text-red-800 border-red-700' : 'bg-slate-50 text-slate-500 border-slate-200'" class="px-2.5 py-1 rounded-lg border text-[11px] font-bold">Habis</button>
                </div>

                <div class="flex gap-1.5">
                    <button type="button" @click="openModal(p)" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700">Edit</button>
                    <button type="button" @click="removeProduct(p.id)" class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-xs font-semibold text-red-700">Hapus</button>
                </div>
            </div>
        </template>
    </section>

    {{-- Tab Kategori --}}
    <section x-cloak x-show="tab === 'categories'" class="bg-white border border-slate-200 rounded-2xl p-4 space-y-4">
        <form method="POST" action="{{ url('/admin/categories') }}" class="flex flex-wrap gap-2 items-end text-xs border-b border-slate-100 pb-4">
            @csrf
            <div class="flex-1 min-w-[180px]">
                <label class="block font-semibold text-slate-600 mb-1">Nama Kategori Baru</label>
                <input type="text" name="name" placeholder="Contoh: Paket Hari Raya" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div class="w-28">
                <label class="block font-semibold text-slate-600 mb-1">Urutan</label>
                <input type="number" name="sort_order" value="4" min="0" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-terracotta text-white font-bold text-xs">+ Tambah Kategori</button>
        </form>

        <div class="divide-y divide-slate-100">
            <template x-for="c in categories" :key="c.id">
                <div class="py-2.5 flex flex-wrap justify-between items-center gap-2 text-sm">
                    <div>
                        <strong x-text="c.name"></strong>
                        <span class="text-xs text-slate-500 ml-2" x-text="'(Urutan: ' + (c.sort_order ?? 0) + ')'"></span>
                    </div>
                    <button type="button" @click="removeCategory(c.id)" class="px-3 py-1 rounded-lg bg-red-50 border border-red-200 text-xs font-semibold text-red-700">Hapus</button>
                </div>
            </template>
        </div>
    </section>

    {{-- Tab Pengaturan Toko --}}
    <section x-cloak x-show="tab === 'settings'" class="bg-white border border-slate-200 rounded-2xl p-4">
        <form method="POST" action="{{ url('/admin/settings') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nama Toko</label>
                <input type="text" name="store_name" x-model="settings.store_name" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Tagline</label>
                <input type="text" name="tagline" x-model="settings.tagline" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nomor WhatsApp Tujuan Order (awalan 62)</label>
                <input type="text" name="whatsapp_number" x-model="settings.whatsapp_number" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Alamat / Area</label>
                <input type="text" name="address" x-model="settings.address" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Jam Buka</label>
                <input type="text" name="opening_hours" x-model="settings.opening_hours" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Status Toko</label>
                <select name="is_open" x-model="settings.is_open" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                    <option value="1">Buka Hari Ini</option>
                    <option value="0">Tutup Sementara</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-terracotta text-white font-bold text-xs">Simpan Pengaturan</button>
        </form>
    </section>

    {{-- Tab Inventory & Mutasi Stok --}}
    <section x-cloak x-show="tab === 'inventory'" class="bg-white border border-slate-200 rounded-2xl p-4 space-y-4">
        <form method="POST" action="{{ url('/admin/inventory/adjust') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end text-xs border-b border-slate-100 pb-4">
            @csrf
            <div class="sm:col-span-4">
                <label class="block font-semibold text-slate-600 mb-1">Pilih Produk</label>
                <select name="product_id" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white" required>
                    <template x-for="p in products" :key="p.id">
                        <option :value="p.id" x-text="p.name + ' (Stok: ' + (p.stock_qty ?? 0) + ')'"></option>
                    </template>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="block font-semibold text-slate-600 mb-1">Jenis Mutasi</label>
                <select name="type" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                    <option value="in">Barang Masuk (+)</option>
                    <option value="out">Barang Keluar (-)</option>
                    <option value="adjustment">Set Stock Opname (=)</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block font-semibold text-slate-600 mb-1">Jumlah</label>
                <input type="number" name="qty" value="5" min="0" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div class="sm:col-span-3">
                <label class="block font-semibold text-slate-600 mb-1">Catatan</label>
                <input type="text" name="note" placeholder="Restok supplier / opname" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            </div>
            <div class="sm:col-span-12 flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-xl bg-terracotta text-white font-bold text-xs">Simpan Mutasi Stok</button>
            </div>
        </form>

        <div>
            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Riwayat Mutasi Stok Terbaru</h3>
            <template x-if="movements.length === 0">
                <p class="text-xs text-slate-500">Belum ada mutasi stok tercatat. Gunakan form di atas atau konfirmasi order WA untuk mencatat mutasi otomatis.</p>
            </template>
            <div class="divide-y divide-slate-100">
                <template x-for="m in movements" :key="m.id">
                    <div class="py-2.5 flex flex-wrap justify-between items-center gap-2 text-xs">
                        <div>
                            <strong class="text-slate-800" x-text="m.product_name"></strong>
                            <span class="text-slate-500 ml-1" x-text="'• ' + (m.note || '-')"></span>
                            <div class="text-[11px] text-slate-400" x-text="m.created_at"></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2 py-0.5 rounded-full font-bold text-[11px]"
                                :class="m.type === 'in' ? 'bg-green-100 text-green-800' : (m.type === 'out' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800')"
                                x-text="m.type === 'in' ? '+' + m.qty + ' Masuk' : (m.type === 'out' ? '-' + m.qty + ' Keluar' : 'Set = ' + m.qty)"
                            ></span>
                            <span class="text-slate-600 font-semibold" x-text="'Sisa: ' + m.balance_after"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- Tab Riwayat Order WA --}}
    <section x-cloak x-show="tab === 'orders'" class="bg-white border border-slate-200 rounded-2xl p-4">
        <template x-if="orders.length === 0">
            <p class="text-xs text-slate-500">Belum ada riwayat order tercatat. Sambungkan endpoint <code>POST /api/orders</code> di backend Laravel untuk mencatat pesanan.</p>
        </template>
        <div class="space-y-3">
            <template x-for="o in orders" :key="o.id">
                <div class="border border-slate-200 rounded-xl p-3 text-xs">
                    <div class="flex justify-between items-center gap-2 flex-wrap">
                        <div class="flex items-center gap-2">
                            <strong class="text-sm" x-text="'#' + o.id + ' — ' + o.customer_name"></strong>
                            <span
                                class="px-2 py-0.5 rounded-full font-bold text-[10.5px]"
                                :class="(o.status || 'pending') === 'confirmed' ? 'bg-green-100 text-green-800' : ((o.status || 'pending') === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800')"
                                x-text="(o.status || 'pending') === 'confirmed' ? 'Dikonfirmasi' : ((o.status || 'pending') === 'cancelled' ? 'Dibatalkan' : 'Pending WA')"
                            ></span>
                        </div>
                        <strong class="text-terracotta text-sm" x-text="formatRp(o.total_amount)"></strong>
                    </div>
                    <p class="text-slate-500 mt-1" x-text="o.delivery_method + ' (' + (o.address || '-') + ')'"></p>
                    <div x-show="(o.status || 'pending') === 'pending'" class="flex gap-2 mt-2.5">
                        <button type="button" @click="processOrder(o, 'confirm')" class="px-3 py-1.5 rounded-lg bg-green-600 text-white font-bold text-[11px]">Konfirmasi (Potong Stok)</button>
                        <button type="button" @click="processOrder(o, 'cancel')" class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-700 font-semibold text-[11px]">Batalkan</button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- Tab Laporan Daily / Weekly / Monthly + Grafik + Cetak --}}
    <section x-cloak x-show="tab === 'reports'" class="print-clean bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 space-y-5">
        {{-- Kop Cetak Fisik (hanya muncul saat Print/PDF) --}}
        <div class="hidden print-only border-b-2 border-slate-800 pb-3 mb-4">
            <div class="flex justify-between items-end">
                <div>
                    <h2 class="text-lg font-bold text-slate-900" x-text="'LAPORAN STOK & ORDER — ' + (report?.store_name || settings.store_name)"></h2>
                    <p class="text-xs text-slate-600" x-text="(settings.address || 'Denpasar, Bali') + ' • WhatsApp: ' + (settings.whatsapp_number || '-')"></p>
                </div>
                <div class="text-right text-xs">
                    <div class="font-bold" x-text="report?.period_label || ''"></div>
                    <div class="text-slate-600" x-text="report?.range_label || ''"></div>
                </div>
            </div>
        </div>

        {{-- Toolbar Filter & Cetak --}}
        <div class="no-print flex flex-wrap justify-between items-center gap-3 border-b border-slate-100 pb-4">
            <div class="flex gap-1.5 flex-wrap">
                <button type="button" @click="loadReport('daily')" :class="reportPeriod === 'daily' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold">Harian (Hari Ini)</button>
                <button type="button" @click="loadReport('weekly')" :class="reportPeriod === 'weekly' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold">Mingguan (7 Hari)</button>
                <button type="button" @click="loadReport('monthly')" :class="reportPeriod === 'monthly' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold">Bulanan (30 Hari)</button>
            </div>

            <div class="flex gap-2">
                <a :href="'/admin/reports/export?period=' + reportPeriod" class="px-3.5 py-1.5 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
                    Export CSV ↓
                </a>
                <button type="button" @click="window.print()" class="px-3.5 py-1.5 rounded-lg bg-terracotta text-white text-xs font-bold">
                    Cetak / Save PDF 🖨
                </button>
            </div>
        </div>

        <template x-if="report">
            <div class="space-y-5">
                {{-- Ringkasan Angka --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                        <span class="text-[11px] text-slate-500">Order Dikonfirmasi</span>
                        <strong class="block text-lg mt-0.5" x-text="report.summary.confirmed_orders"></strong>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                        <span class="text-[11px] text-slate-500">Omzet Terkonfirmasi</span>
                        <strong class="block text-lg mt-0.5 text-terracotta" x-text="formatRp(report.summary.confirmed_revenue)"></strong>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3">
                        <span class="text-[11px] text-emerald-700">Total Barang Masuk</span>
                        <strong class="block text-lg mt-0.5 text-emerald-800" x-text="'+' + report.summary.total_in"></strong>
                    </div>
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3">
                        <span class="text-[11px] text-amber-800">Total Barang Keluar</span>
                        <strong class="block text-lg mt-0.5 text-amber-900" x-text="'-' + report.summary.total_out"></strong>
                    </div>
                </div>

                {{-- 2 Grafik Chart.js --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border border-slate-200 rounded-xl p-3.5">
                        <h3 class="text-xs font-bold text-slate-700 mb-2">Tren Barang Masuk vs Keluar</h3>
                        <div class="h-52"><canvas id="trendChart"></canvas></div>
                    </div>
                    <div class="border border-slate-200 rounded-xl p-3.5">
                        <h3 class="text-xs font-bold text-slate-700 mb-2">Top Produk Paling Laku (Keluar)</h3>
                        <div class="h-52"><canvas id="topProductsChart"></canvas></div>
                    </div>
                </div>

                {{-- Tabel Analisis Kebutuhan Stok & Saran ROP --}}
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Analisis Kebutuhan Stok &amp; Rekomendasi ROP</h3>
                        <span class="text-[11px] text-slate-500" x-text="report.range_label"></span>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-100 text-slate-600">
                                <tr>
                                    <th class="px-3 py-2">Produk</th>
                                    <th class="px-3 py-2 text-right">Stok</th>
                                    <th class="px-3 py-2 text-right">Masuk</th>
                                    <th class="px-3 py-2 text-right">Keluar</th>
                                    <th class="px-3 py-2 text-right">Rata2/Hr</th>
                                    <th class="px-3 py-2 text-right">ROP Kini</th>
                                    <th class="px-3 py-2 text-right">Saran ROP</th>
                                    <th class="px-3 py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="row in report.product_analysis" :key="row.id">
                                    <tr>
                                        <td class="px-3 py-2">
                                            <strong class="text-slate-800" x-text="row.name"></strong>
                                            <div class="text-[10.5px] text-slate-400" x-text="row.unit"></div>
                                        </td>
                                        <td class="px-3 py-2 text-right font-bold" x-text="row.stock_qty"></td>
                                        <td class="px-3 py-2 text-right text-emerald-700" x-text="'+' + row.qty_in"></td>
                                        <td class="px-3 py-2 text-right text-amber-800 font-semibold" x-text="row.qty_out"></td>
                                        <td class="px-3 py-2 text-right" x-text="row.avg_daily_out"></td>
                                        <td class="px-3 py-2 text-right" x-text="row.rop_limit"></td>
                                        <td class="px-3 py-2 text-right font-bold text-terracotta" x-text="row.suggested_rop"></td>
                                        <td class="px-3 py-2 text-center">
                                            <span
                                                class="px-2 py-0.5 rounded-full font-bold text-[10px]"
                                                :class="row.needs_restock ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'"
                                                x-text="row.needs_restock ? 'RESTOK' : 'AMAN'"
                                            ></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Kolom Tanda Tangan Cetak Fisik --}}
                <div class="hidden print-only pt-8 flex justify-end">
                    <div class="text-center text-xs w-52">
                        <p>Denpasar, {{ date('d M Y') }}</p>
                        <p class="font-semibold mt-1">Pemilik Toko</p>
                        <div class="h-14"></div>
                        <p class="border-t border-slate-400 pt-1 font-bold" x-text="report.store_name"></p>
                    </div>
                </div>
            </div>
        </template>
    </section>

    {{-- Modal Tambah / Edit Produk --}}
    <div x-cloak x-show="modalOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" @click.self="modalOpen = false">
        <div class="bg-white rounded-2xl w-full max-w-md p-5 max-h-[90vh] overflow-y-auto">
            <h3 class="text-base font-bold mb-3" x-text="form.id ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
            <form :action="form.id ? '/admin/products/' + form.id : '/admin/products'" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <template x-if="form.id">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Kategori</label>
                    <select name="category_id" x-model="form.category_id" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                        <template x-for="c in categories" :key="c.id">
                            <option :value="c.id" x-text="c.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Nama Produk</label>
                    <input type="text" name="name" x-model="form.name" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Satuan</label>
                        <input type="text" name="unit" x-model="form.unit" placeholder="1 Bal (800g)" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" x-model="form.price" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Label Varian (Opsional)</label>
                    <input type="text" name="variant_label" x-model="form.variant_label" placeholder="Aroma Cendana" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Status Stok</label>
                        <select name="stock_status" x-model="form.stock_status" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm bg-white">
                            <option value="ready">Ready</option>
                            <option value="preorder">Pre-Order</option>
                            <option value="out_of_stock">Habis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Ikon Emoji</label>
                        <input type="text" name="icon" x-model="form.icon" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Foto Produk (Opsional, maks 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Jumlah Stok Saat Ini</label>
                        <input type="number" name="stock_qty" x-model="form.stock_qty" min="0" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Batas ROP (Restok)</label>
                        <input type="number" name="rop_limit" x-model="form.rop_limit" min="0" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" x-model="form.description" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-xl border border-slate-200 font-semibold">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-terracotta text-white font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function adminApp(initialSettings, initialCategories, initialProducts, initialOrders, initialMovements = []) {
    return {
        tab: 'products',
        settings: initialSettings,
        categories: initialCategories,
        products: initialProducts,
        orders: initialOrders,
        movements: initialMovements,
        reportPeriod: 'weekly',
        report: null,
        trendChartInstance: null,
        topChartInstance: null,
        modalOpen: false,
        form: { id: null, category_id: 1, name: '', unit: '', variant_label: '', price: 0, stock_status: 'ready', stock_qty: 20, rop_limit: 5, icon: '🪔', description: '' },

        formatRp(n) {
            return 'Rp' + Number(n || 0).toLocaleString('id-ID');
        },

        countByStatus(status) {
            return this.products.filter((p) => p.stock_status === status).length;
        },

        countRopAlerts() {
            return this.products.filter((p) => Number(p.stock_qty ?? 0) <= Number(p.rop_limit ?? 0)).length;
        },

        async removeCategory(id) {
            if (!confirm('Hapus kategori ini?')) return;
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch(`/admin/categories/${id}`, {
                method: 'DELETE',
                headers: { ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                alert(data.error || 'Gagal menghapus kategori.');
                return;
            }
            this.categories = this.categories.filter((c) => c.id !== id);
        },

        async processOrder(order, action) {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch(`/admin/orders/${order.id}/${action}`, {
                method: 'POST',
                headers: { ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                alert(data.error || 'Gagal memproses order.');
                return;
            }
            window.location.reload();
        },

        async loadReport(period = null) {
            if (period) this.reportPeriod = period;
            const res = await fetch(`/admin/reports?period=${this.reportPeriod}`);
            const data = await res.json();
            if (!data.ok) return;
            this.report = data;
            this.$nextTick(() => this.renderCharts());
        },

        renderCharts() {
            if (!this.report || typeof Chart === 'undefined') return;

            const trendCtx = document.getElementById('trendChart');
            if (trendCtx) {
                if (this.trendChartInstance) this.trendChartInstance.destroy();
                this.trendChartInstance = new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: this.report.trend.labels,
                        datasets: [
                            {
                                label: 'Masuk',
                                data: this.report.trend.in_series,
                                borderColor: '#15803D',
                                backgroundColor: 'rgba(21,128,61,0.12)',
                                tension: 0.3,
                                fill: true,
                            },
                            {
                                label: 'Keluar',
                                data: this.report.trend.out_series,
                                borderColor: '#9A3412',
                                backgroundColor: 'rgba(154,52,18,0.12)',
                                tension: 0.3,
                                fill: true,
                            },
                        ],
                    },
                    options: { animation: false, responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } },
                });
            }

            const topCtx = document.getElementById('topProductsChart');
            if (topCtx) {
                if (this.topChartInstance) this.topChartInstance.destroy();
                const top5 = this.report.product_analysis.slice(0, 5);
                this.topChartInstance = new Chart(topCtx, {
                    type: 'bar',
                    data: {
                        labels: top5.map((p) => p.name.length > 18 ? p.name.slice(0, 18) + '…' : p.name),
                        datasets: [{
                            label: 'Terjual / Keluar',
                            data: top5.map((p) => p.qty_out),
                            backgroundColor: '#D97706',
                            borderRadius: 6,
                        }],
                    },
                    options: { animation: false, indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
                });
            }
        },

        async toggleStock(product, newStatus) {
            product.stock_status = newStatus;
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                await fetch(`/admin/products/${product.id}/stock`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
                    },
                    body: JSON.stringify({ stock_status: newStatus }),
                });
            } catch (_) {}
        },

        async removeProduct(id) {
            if (!confirm('Hapus produk ini?')) return;
            this.products = this.products.filter((p) => p.id !== id);
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                await fetch(`/admin/products/${id}`, {
                    method: 'DELETE',
                    headers: { ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
                });
            } catch (_) {}
        },

        openModal(product = null) {
            if (product) {
                this.form = { ...product };
            } else {
                this.form = {
                    id: null,
                    category_id: this.categories[0]?.id || 1,
                    name: '',
                    unit: '',
                    variant_label: '',
                    price: 0,
                    stock_status: 'ready',
                    stock_qty: 20,
                    rop_limit: 5,
                    icon: '🪔',
                    description: '',
                };
            }
            this.modalOpen = true;
        },
    };
}
</script>
@endpush
