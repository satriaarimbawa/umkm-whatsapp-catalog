@extends('layouts.app')

@section('title', ($settings['store_name'] ?? 'Sari Dharma') . ' — Katalog Dupa & Sarana Sembahyang')
@section('body_class', 'bg-linen text-espresso font-sans antialiased min-h-screen')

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
        ['id' => 1, 'category_name' => 'Dupa & Kemenyan', 'name' => 'Dupa Harum Cendana', 'unit' => '1 Bal (800g)', 'sell_unit' => 'Per Bal (isi ±400 batang)', 'package_detail' => 'Berat 800 gram • Panjang 32 cm', 'variant_label' => 'Aroma Cendana Asli', 'usage_note' => 'Sembahyang harian, Purnama/Tilem & persediaan merajan', 'price' => 60000, 'stock_status' => 'ready', 'icon' => 'dupa', 'image_path' => '', 'description' => 'Dupa batang abu dingin, wangi tahan lama untuk sembahyang harian maupun rahinan.'],
        ['id' => 2, 'category_name' => 'Dupa & Kemenyan', 'name' => 'Dupa Gaharu Wangi Halus', 'unit' => '1 Pack (200g)', 'sell_unit' => 'Per Pack (isi ±100 batang)', 'package_detail' => 'Berat 200 gram • Panjang 28 cm', 'variant_label' => 'Aroma Gaharu', 'usage_note' => 'Sembahyang harian di rumah atau dibawa bepergian', 'price' => 18000, 'stock_status' => 'ready', 'icon' => 'dupa', 'image_path' => '', 'description' => 'Kemasan praktis harian, asap lembut tidak perih di mata.'],
        ['id' => 3, 'category_name' => 'Dupa & Kemenyan', 'name' => 'Dupa Kerucut Menyan', 'unit' => '1 Toples (50 pcs)', 'sell_unit' => 'Per Toples (isi 50 kerucut)', 'package_detail' => 'Tinggi kerucut ±3,5 cm • Nyala ±15 menit', 'variant_label' => 'Menyan Madu', 'usage_note' => 'Persembahyangan di merajan maupun ruang sembahyang', 'price' => 25000, 'stock_status' => 'ready', 'icon' => 'kerucut', 'image_path' => '', 'description' => 'Cocok untuk persembahyangan di merajan maupun di ruang sembahyang.'],
        ['id' => 4, 'category_name' => 'Bokor & Dulang', 'name' => 'Bokor Kuningan Ukir Bali', 'unit' => '1 Pcs (25 cm)', 'sell_unit' => 'Per Buah (Pcs)', 'package_detail' => 'Diameter 25 cm • Bahan kuningan tebal', 'variant_label' => 'Ukuran Sedang', 'usage_note' => 'Wadah sarana banten canang, tirta & upacara', 'price' => 185000, 'stock_status' => 'ready', 'icon' => 'bokor', 'image_path' => '', 'description' => 'Bahan kuningan tebal dengan ukiran khas Bali, mudah dibersihkan.'],
        ['id' => 5, 'category_name' => 'Bokor & Dulang', 'name' => 'Dulang Fiber Ukir Emas', 'unit' => '1 Pcs (35 cm)', 'sell_unit' => 'Per Buah (Pcs)', 'package_detail' => 'Diameter 35 cm • Fiber ringan anti-rayap', 'variant_label' => 'Motif Bali Klasik', 'usage_note' => 'Banten otonan, pajegan & hari raya Galungan/Kuningan', 'price' => 140000, 'stock_status' => 'preorder', 'icon' => 'dulang', 'image_path' => '', 'description' => 'Ringan namun kokoh, cocok untuk banten otonan dan hari raya.'],
        ['id' => 6, 'category_name' => 'Bokor & Dulang', 'name' => 'Sangku / Tempat Tirta', 'unit' => '1 Set', 'sell_unit' => 'Per Set (Sangku + Gayung)', 'package_detail' => 'Diameter ±14 cm • Kuningan + Gayung kecil', 'variant_label' => 'Ukuran Standar', 'usage_note' => 'Wadah tirta pembersihan / penglukatan', 'price' => 125000, 'stock_status' => 'ready', 'icon' => 'sangku', 'image_path' => '', 'description' => 'Satu set tempat tirta kuningan lengkap dengan gayung kecil.'],
        ['id' => 7, 'category_name' => 'Pelengkap Sembahyang', 'name' => 'Pedupaan Tanah Liat Ukir', 'unit' => '1 Pcs (12 cm)', 'sell_unit' => 'Per Buah (Pcs)', 'package_detail' => 'Tinggi 12 cm • Tanah liat bakar tahan panas', 'variant_label' => 'Terracotta Natural', 'usage_note' => 'Tempat menancapkan dupa batang maupun kerucut', 'price' => 35000, 'stock_status' => 'ready', 'icon' => 'pedupaan', 'image_path' => '', 'description' => 'Tempat dupa tahan panas dari pengerajin lokal Bali.'],
        ['id' => 8, 'category_name' => 'Pelengkap Sembahyang', 'name' => 'Kain Poleng Saput Pelinggih', 'unit' => '1 Lembar (1m)', 'sell_unit' => 'Per Lembar (Panjang 1 meter)', 'package_detail' => 'Lebar ±110 cm × Panjang 1 meter • Katun halus', 'variant_label' => 'Kotak Sedang', 'usage_note' => 'Saput pelinggih, penjor & perlengkapan pura', 'price' => 45000, 'stock_status' => 'out_of_stock', 'icon' => 'kain', 'image_path' => '', 'description' => 'Kain poleng rapi untuk pelinggih dan sarana upacara.'],
    ];
@endphp

@section('content')
<div x-data="katalogApp(@js($storeSettings), @js($categoryList), @js($productList))" class="min-h-screen pb-24 lg:pb-14">

    {{-- Minimalist Sticky Top Navbar --}}
    <nav class="sticky top-0 z-30 bg-linen/90 backdrop-blur-md border-b border-espresso/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full bg-terracotta text-white flex items-center justify-center font-serif font-bold text-base shrink-0">
                    SD
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-serif font-bold text-base sm:text-lg text-espresso truncate" x-text="settings.store_name"></span>
                        <span
                            class="inline-flex items-center gap-1 text-[10.5px] font-semibold px-2 py-0.5 rounded-full"
                            :class="settings.is_open ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="settings.is_open ? 'bg-emerald-600' : 'bg-red-600'"></span>
                            <span x-text="settings.is_open ? 'Buka' : 'Tutup'"></span>
                        </span>
                    </div>
                    <p class="text-[11px] text-espresso/60 truncate hidden sm:block" x-text="settings.address + ' • ' + settings.opening_hours"></p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ url('/admin') }}" class="hidden sm:inline-block text-xs font-semibold text-espresso/75 hover:text-terracotta px-3 py-2 rounded-full bg-white/80 shadow-sm transition">
                    Kelola Toko
                </a>

                {{-- Tombol Keranjang Navbar (HP & Desktop) --}}
                <button
                    type="button"
                    @click="cartOpen = true"
                    class="relative inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-espresso text-white text-xs font-bold shadow-sm hover:bg-terracotta transition"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 7h12l-1 13H7L6 7Z"/>
                        <path d="M9 7V5a3 3 0 0 1 6 0v2"/>
                    </svg>
                    <span>Keranjang</span>
                    <span
                        x-show="cartCount > 0"
                        x-text="cartCount"
                        class="min-w-[18px] h-[18px] px-1 rounded-full bg-amber-400 text-espresso text-[10.5px] font-extrabold flex items-center justify-center"
                    ></span>
                </button>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-5">
        {{-- Warm Artisan Hero Banner --}}
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#EFE7DC] via-[#F4E6D4] to-[#EAD3B8] p-6 sm:p-8 mb-6 shadow-[0_4px_24px_rgba(44,38,33,0.06)]">
            <div class="max-w-xl relative z-10">
                <span class="inline-block text-[11px] font-semibold tracking-wider uppercase text-terracotta bg-white/70 px-3 py-1 rounded-full mb-3">
                    Sarana Sembahyang Bali • Eceran & Bal
                </span>
                <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso leading-snug">
                    Kebutuhan Dupa &amp; Upacara, <span class="italic text-terracotta">praktis dipesan</span> lewat WhatsApp.
                </h1>
                <p class="text-xs sm:text-sm text-espresso/75 mt-2.5 leading-relaxed">
                    Klik produk untuk melihat detail dan menambahkannya ke keranjang, lalu kirim format pesanan rapi langsung ke WhatsApp toko.
                </p>
                <div class="flex flex-wrap gap-2 mt-4 text-[11px] font-medium text-espresso/80">
                    <span class="bg-white/75 px-3 py-1 rounded-full">✓ Balas cepat via WA</span>
                    <span class="bg-white/75 px-3 py-1 rounded-full">✓ Bisa ambil di toko / kurir</span>
                    <span class="bg-white/75 px-3 py-1 rounded-full" x-text="'📍 ' + settings.address"></span>
                </div>
            </div>

            <svg class="hidden md:block absolute right-6 bottom-0 w-52 h-52 text-terracotta/10 pointer-events-none" viewBox="0 0 200 200" fill="currentColor">
                <path d="M100 20 C118 55 135 80 135 115 C135 145 118 165 100 175 C82 165 65 145 65 115 C65 80 82 55 100 20 Z"/>
                <path d="M100 175 C65 160 35 135 28 95 C55 102 80 120 100 175 Z"/>
                <path d="M100 175 C135 160 165 135 172 95 C145 102 120 120 100 175 Z"/>
            </svg>
        </section>

        {{-- Soft Search & Filter Bar --}}
        <div class="flex flex-col sm:flex-row gap-2.5 sm:items-center mb-3">
            <div class="relative flex-1">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-espresso/40 text-sm">⌕</span>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari dupa cendana, bokor kuningan, dulang..."
                    class="w-full pl-9 pr-4 py-2.5 rounded-full bg-white text-sm text-espresso placeholder:text-espresso/40 shadow-[0_2px_10px_rgba(44,38,33,0.05)] focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                >
            </div>
            <button
                type="button"
                @click="readyOnly = !readyOnly"
                class="px-4 py-2.5 rounded-full text-xs font-semibold transition whitespace-nowrap shadow-[0_2px_10px_rgba(44,38,33,0.05)]"
                :class="readyOnly ? 'bg-emerald-700 text-white' : 'bg-white text-espresso/75 hover:bg-sand'"
            >
                <span x-text="readyOnly ? '✓ Stok Ready Saja' : 'Tampilkan Ready Saja'"></span>
            </button>
        </div>

        {{-- Category Pills --}}
        <div class="flex gap-2 overflow-x-auto pb-5 no-scrollbar">
            <button
                type="button"
                @click="activeCategory = 'Semua'"
                class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition"
                :class="activeCategory === 'Semua' ? 'bg-espresso text-white shadow-sm' : 'bg-white/80 text-espresso/70 hover:bg-white'"
            >
                Semua Produk
            </button>
            <template x-for="cat in categories" :key="cat.id">
                <button
                    type="button"
                    @click="activeCategory = cat.name"
                    class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition"
                    :class="activeCategory === cat.name ? 'bg-espresso text-white shadow-sm' : 'bg-white/80 text-espresso/70 hover:bg-white'"
                    x-text="cat.name"
                ></button>
            </template>
        </div>

        {{-- Full-Width Clean Product Grid (2 col HP, 3 col Tablet, 4 col Desktop) --}}
        <main class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-5">
            <template x-if="filteredProducts.length === 0">
                <div class="col-span-full text-center py-14 px-4 bg-white rounded-3xl shadow-sm text-sm text-espresso/60">
                    Produk tidak ditemukan. Coba kata kunci lain atau ubah filter kategori.
                </div>
            </template>

            <template x-for="product in filteredProducts" :key="product.id">
                <article
                    @click="openDetail(product)"
                    class="group bg-white rounded-2xl overflow-hidden flex flex-col justify-between cursor-pointer shadow-[0_2px_12px_rgba(44,38,33,0.05)] hover:shadow-[0_12px_28px_rgba(44,38,33,0.10)] hover:-translate-y-0.5 transition-all duration-200"
                >
                    {{-- 4:3 Soft Thumbnail --}}
                    <div class="aspect-[4/3] bg-gradient-to-br from-[#FBF7F0] to-[#F1E6D6] flex items-center justify-center relative overflow-hidden">
                        <span
                            class="absolute top-2.5 left-2.5 text-[10px] font-bold px-2.5 py-0.5 rounded-full backdrop-blur-sm"
                            :class="{
                                'bg-emerald-100/90 text-emerald-800': product.stock_status === 'ready',
                                'bg-amber-100/90 text-amber-800': product.stock_status === 'preorder',
                                'bg-red-100/90 text-red-800': product.stock_status === 'out_of_stock',
                            }"
                            x-text="statusLabel(product.stock_status)"
                        ></span>

                        <span
                            x-show="cart[product.id] > 0"
                            x-text="cart[product.id] + ' di keranjang'"
                            class="absolute top-2.5 right-2.5 text-[10px] font-bold px-2 py-0.5 rounded-full bg-espresso text-white"
                        ></span>

                        <template x-if="product.image_path">
                            <img :src="product.image_path" :alt="product.name" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </template>
                        <template x-if="!product.image_path">
                            <div class="w-16 h-16 rounded-2xl bg-white/70 flex items-center justify-center shadow-inner group-hover:scale-105 transition duration-300" x-html="productSvg(product.icon)"></div>
                        </template>
                    </div>

                    {{-- Clean Card Body (Tanpa tombol menumpuk) --}}
                    <div class="p-3.5 sm:p-4 flex-1 flex flex-col">
                        <span class="text-[10.5px] font-semibold tracking-wide text-saffron" x-text="product.category_name"></span>
                        <h2 class="font-serif text-sm sm:text-[15px] font-semibold leading-snug mt-0.5 text-espresso group-hover:text-terracotta transition" x-text="product.name"></h2>
                        <p class="text-[11.5px] text-espresso/55 mt-1" x-text="product.unit + (product.variant_label ? ' • ' + product.variant_label : '')"></p>
                        <div class="mt-auto pt-3 flex items-center justify-between gap-2">
                            <span class="text-sm sm:text-[15px] font-extrabold text-terracotta" x-text="formatRp(product.price)"></span>
                            <span class="text-[11px] font-semibold text-espresso/45 group-hover:text-terracotta transition">Detail →</span>
                        </div>
                    </div>
                </article>
            </template>
        </main>

        {{-- Footer Mobile Admin Link --}}
        <div class="text-center py-6 text-xs text-espresso/55 sm:hidden">
            <a href="{{ url('/admin') }}" class="text-terracotta font-semibold hover:underline">Kelola Toko (Admin) →</a>
        </div>
    </div>

    {{-- Toast Feedback --}}
    <div
        x-cloak
        x-show="toastMsg"
        x-transition
        class="fixed top-20 left-1/2 -translate-x-1/2 bg-espresso text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-lg z-50"
        x-text="toastMsg"
    ></div>

    {{-- Mobile Floating Cart Bar --}}
    <div
        x-cloak
        x-show="cartCount > 0 && !cartOpen && !checkoutOpen"
        x-transition
        class="lg:hidden fixed bottom-4 left-1/2 -translate-x-1/2 w-[calc(100%-28px)] max-w-[440px] bg-espresso text-white px-4 py-3 rounded-full flex items-center justify-between shadow-2xl z-20"
    >
        <div class="pl-2">
            <small class="block text-[10.5px] text-amber-200/80" x-text="cartCount + ' item di keranjang'"></small>
            <strong class="text-sm font-bold text-white" x-text="formatRp(cartTotal)"></strong>
        </div>
        <button type="button" @click="cartOpen = true" class="bg-wa hover:bg-[#0e7266] text-white px-5 py-2.5 rounded-full text-xs font-bold transition">
            Lihat Keranjang →
        </button>
    </div>

    {{-- Modal Detail Produk (Wajib dibuka dulu sebelum masuk keranjang) --}}
    <div x-cloak x-show="detailProduct" class="fixed inset-0 bg-espresso/50 backdrop-blur-xs flex items-end md:items-center justify-center md:p-4 z-50" @click.self="detailProduct = null">
        <template x-if="detailProduct">
        <div class="w-full max-w-[460px] bg-white rounded-t-3xl md:rounded-3xl p-6 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex justify-between items-start gap-3 mb-3">
                <div>
                    <span class="text-[11px] font-semibold text-saffron" x-text="detailProduct.category_name"></span>
                    <h3 class="font-serif text-lg font-bold text-espresso" x-text="detailProduct.name"></h3>
                </div>
                <button type="button" @click="detailProduct = null" class="w-8 h-8 rounded-full bg-linen font-bold text-espresso/70">✕</button>
            </div>

            <div class="h-48 bg-gradient-to-br from-[#FBF7F0] to-[#F1E6D6] rounded-2xl flex items-center justify-center mb-4 overflow-hidden">
                <template x-if="detailProduct.image_path">
                    <img :src="detailProduct.image_path" :alt="detailProduct.name" class="w-full h-full object-cover">
                </template>
                <template x-if="!detailProduct.image_path">
                    <div class="w-20 h-20 rounded-2xl bg-white/80 flex items-center justify-center" x-html="productSvg(detailProduct.icon)"></div>
                </template>
            </div>

            <div class="flex items-center justify-between gap-2">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-xl font-extrabold text-terracotta" x-text="formatRp(detailProduct.price)"></span>
                    <span class="text-xs font-semibold text-espresso/60" x-text="'/ ' + detailProduct.unit"></span>
                </div>
                <span
                    class="text-[10.5px] font-bold px-2.5 py-0.5 rounded-full"
                    :class="{
                        'bg-emerald-100 text-emerald-800': detailProduct.stock_status === 'ready',
                        'bg-amber-100 text-amber-800': detailProduct.stock_status === 'preorder',
                        'bg-red-100 text-red-800': detailProduct.stock_status === 'out_of_stock',
                    }"
                    x-text="statusLabel(detailProduct.stock_status)"
                ></span>
            </div>

            {{-- Rincian Satuan & Spesifikasi Produk --}}
            <div class="mt-3.5 bg-linen rounded-2xl p-3.5 space-y-2 text-xs">
                <div class="font-bold text-espresso/80 uppercase tracking-wider text-[10.5px] mb-1">Rincian Produk</div>
                <div class="flex justify-between gap-3">
                    <span class="text-espresso/55">Dijual per</span>
                    <strong class="text-espresso text-right" x-text="detailProduct.sell_unit || detailProduct.unit"></strong>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-espresso/55">Isi / Ukuran</span>
                    <span class="text-espresso font-medium text-right" x-text="detailProduct.package_detail || detailProduct.unit"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-espresso/55">Varian / Motif</span>
                    <span class="text-espresso font-medium text-right" x-text="detailProduct.variant_label || 'Standar'"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-espresso/55">Cocok untuk</span>
                    <span class="text-espresso font-medium text-right" x-text="detailProduct.usage_note || 'Sembahyang harian & hari raya'"></span>
                </div>
            </div>

            <p class="text-xs sm:text-sm text-espresso/75 leading-relaxed mt-3 mb-5" x-text="detailProduct.description || 'Sarana sembahyang berkualitas untuk kebutuhan harian maupun rahinan.'"></p>

            {{-- Pilih Jumlah & Masukkan ke Keranjang --}}
            <div x-show="detailProduct.stock_status !== 'out_of_stock'" class="flex items-center gap-3">
                <div class="flex items-center bg-linen rounded-full px-2 py-1.5">
                    <button type="button" @click="detailQty = Math.max(1, detailQty - 1)" class="w-8 h-8 rounded-full bg-white text-espresso font-bold shadow-xs">-</button>
                    <span class="w-9 text-center text-sm font-bold text-espresso" x-text="detailQty"></span>
                    <button type="button" @click="detailQty++" class="w-8 h-8 rounded-full bg-white text-espresso font-bold shadow-xs">+</button>
                </div>
                <button
                    type="button"
                    @click="addFromDetail()"
                    class="flex-1 py-3 px-4 rounded-full bg-terracotta hover:bg-[#7C2D12] text-white text-xs sm:text-sm font-bold transition"
                >
                    <span x-text="'+ Keranjang (' + formatRp(detailProduct.price * detailQty) + ')'"></span>
                </button>
            </div>

            <button
                x-show="detailProduct.stock_status === 'out_of_stock'"
                type="button"
                disabled
                class="w-full py-3 rounded-full bg-sand text-espresso/40 text-sm font-bold cursor-not-allowed"
            >
                Stok Sedang Habis
            </button>
        </div>
        </template>
    </div>

    {{-- Slide-Over Cart Drawer (Desktop kanan / Mobile bawah) --}}
    <div x-cloak x-show="cartOpen" class="fixed inset-0 bg-espresso/50 backdrop-blur-xs flex items-end md:items-stretch md:justify-end z-50" @click.self="cartOpen = false">
        <div class="w-full md:max-w-md bg-white rounded-t-3xl md:rounded-none md:rounded-l-3xl p-6 max-h-[88vh] md:max-h-full md:h-full flex flex-col shadow-2xl">
            <div class="flex justify-between items-center pb-4 border-b border-espresso/10">
                <div>
                    <h3 class="font-serif text-lg font-bold text-espresso">Keranjang Belanja</h3>
                    <p class="text-xs text-espresso/55" x-text="cartCount + ' item dipilih'"></p>
                </div>
                <button type="button" @click="cartOpen = false" class="w-8 h-8 rounded-full bg-linen font-bold text-espresso/70">✕</button>
            </div>

            <div class="flex-1 overflow-y-auto py-4 space-y-3">
                <template x-if="cartCount === 0">
                    <div class="text-center py-14 px-4 bg-linen rounded-2xl text-xs text-espresso/60 leading-relaxed">
                        Keranjang belanja masih kosong.<br>Silakan klik produk yang ingin dipesan.
                    </div>
                </template>

                <template x-for="item in cartItems" :key="item.id">
                    <div class="bg-linen rounded-2xl p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="font-serif text-sm font-semibold text-espresso truncate" x-text="item.name"></div>
                            <div class="text-[11.5px] text-espresso/55" x-text="item.unit + ' • ' + formatRp(item.price)"></div>
                            <div class="text-xs font-extrabold text-terracotta mt-1" x-text="formatRp(item.price * item.qty)"></div>
                        </div>

                        <div class="flex flex-col items-end gap-1.5">
                            <div class="flex items-center bg-white rounded-full px-1.5 py-1 shadow-xs">
                                <button type="button" @click="updateQty(item.id, -1)" class="w-6 h-6 rounded-full hover:bg-linen font-bold text-xs">-</button>
                                <span class="w-7 text-center text-xs font-bold" x-text="item.qty"></span>
                                <button type="button" @click="updateQty(item.id, 1)" class="w-6 h-6 rounded-full hover:bg-linen font-bold text-xs">+</button>
                            </div>
                            <button type="button" @click="removeItem(item.id)" class="text-[11px] font-semibold text-red-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="cartCount > 0" class="pt-4 border-t border-espresso/10">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-xs font-semibold text-espresso/70">Total Estimasi</span>
                    <strong class="text-lg font-extrabold text-terracotta" x-text="formatRp(cartTotal)"></strong>
                </div>
                <button
                    type="button"
                    @click="cartOpen = false; checkoutOpen = true"
                    class="w-full py-3.5 rounded-full bg-wa hover:bg-[#0e7266] text-white text-sm font-bold transition"
                >
                    Lanjut Checkout WhatsApp →
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Checkout WhatsApp --}}
    <div x-cloak x-show="checkoutOpen" class="fixed inset-0 bg-espresso/50 backdrop-blur-xs flex items-end md:items-center justify-center md:p-4 z-50" @click.self="checkoutOpen = false">
        <div class="w-full max-w-[490px] bg-white rounded-t-3xl md:rounded-3xl p-6 max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-serif text-lg font-bold text-espresso">Kirim Pesanan ke WhatsApp</h3>
                <button type="button" @click="checkoutOpen = false" class="w-8 h-8 rounded-full bg-linen font-bold text-espresso/70">✕</button>
            </div>

            <div class="bg-linen rounded-2xl p-3.5 mb-4 text-xs space-y-1.5">
                <template x-for="item in cartItems" :key="item.id">
                    <div class="flex justify-between gap-2">
                        <span x-text="item.name + ' × ' + item.qty"></span>
                        <strong x-text="formatRp(item.price * item.qty)"></strong>
                    </div>
                </template>
                <div class="border-t border-espresso/10 pt-2 mt-2 flex justify-between font-extrabold text-terracotta text-sm">
                    <span>Total Estimasi</span>
                    <span x-text="formatRp(cartTotal)"></span>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-espresso/70 mb-1">Nama Pemesan</label>
                    <input type="text" x-model="customer.name" placeholder="Contoh: Made / Putu" class="w-full px-3.5 py-2.5 bg-linen rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-terracotta/30">
                </div>
                <div>
                    <label class="block font-semibold text-espresso/70 mb-1">Metode Pengambilan</label>
                    <select x-model="customer.delivery" class="w-full px-3.5 py-2.5 bg-linen rounded-xl text-sm focus:outline-none">
                        <option value="Kirim Kurir Lokal">Kirim Kurir Lokal (Area Bali)</option>
                        <option value="Ambil di Toko">Ambil Sendiri di Toko</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-espresso/70 mb-1">Alamat / Patokan Banjar</label>
                    <input type="text" x-model="customer.address" placeholder="Contoh: Jl. Tukad Yeh Aya / Br. Tegal" class="w-full px-3.5 py-2.5 bg-linen rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-terracotta/30">
                </div>
                <div>
                    <label class="block font-semibold text-espresso/70 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea rows="2" x-model="customer.note" placeholder="Contoh: Mohon dibungkus rapi" class="w-full px-3.5 py-2.5 bg-linen rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-terracotta/30"></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-espresso/70 mb-1">Preview Format Pesan WhatsApp</label>
                    <pre class="bg-emerald-50 border border-emerald-200 rounded-2xl p-3 text-[11.5px] text-emerald-950 whitespace-pre-wrap font-sans leading-relaxed" x-text="waMessage"></pre>
                </div>
            </div>

            <div class="flex gap-2.5 mt-4">
                <button type="button" @click="copyWa()" class="flex-1 py-3 rounded-full bg-sand text-xs font-bold text-espresso" x-text="copied ? 'Tersalin ✓' : 'Salin Teks'"></button>
                <button type="button" @click="sendWa()" class="flex-[2] py-3 rounded-full bg-wa hover:bg-[#0e7266] text-white text-xs font-bold">Buka WhatsApp →</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function katalogApp(initialSettings, initialCategories, initialProducts) {
    return {
        settings: initialSettings,
        categories: initialCategories,
        products: initialProducts,
        search: '',
        activeCategory: 'Semua',
        readyOnly: false,
        cart: JSON.parse(localStorage.getItem('sari_dharma_laravel_cart') || '{}'),
        detailProduct: null,
        detailQty: 1,
        cartOpen: false,
        checkoutOpen: false,
        copied: false,
        toastMsg: '',
        customer: {
            name: '',
            delivery: 'Kirim Kurir Lokal',
            address: '',
            note: '',
        },

        get filteredProducts() {
            return this.products.filter((p) => {
                const matchCat = this.activeCategory === 'Semua' || p.category_name === this.activeCategory;
                const q = this.search.toLowerCase();
                const matchSearch =
                    p.name.toLowerCase().includes(q) ||
                    (p.variant_label || '').toLowerCase().includes(q);
                const matchReady = !this.readyOnly || p.stock_status === 'ready';
                return matchCat && matchSearch && matchReady;
            });
        },

        get cartItems() {
            return Object.entries(this.cart)
                .map(([id, qty]) => {
                    const p = this.products.find((item) => Number(item.id) === Number(id));
                    return p ? { ...p, qty } : null;
                })
                .filter(Boolean);
        },

        get cartCount() {
            return this.cartItems.reduce((sum, item) => sum + item.qty, 0);
        },

        get cartTotal() {
            return this.cartItems.reduce((sum, item) => sum + (Number(item.price) * item.qty), 0);
        },

        get waMessage() {
            const lines = [`Om Swastiastu, saya mau pesan dari Katalog ${this.settings.store_name}:`, ''];
            this.cartItems.forEach((item, idx) => {
                lines.push(`${idx + 1}. ${item.name} (${item.unit}) x ${item.qty} = ${this.formatRp(item.price * item.qty)}`);
            });
            lines.push(
                '',
                `Total Estimasi: ${this.formatRp(this.cartTotal)}`,
                `Nama: ${this.customer.name.trim() || 'Pembeli'}`,
                `Pengiriman: ${this.customer.delivery} (${this.customer.address.trim() || '-'})`,
                `Catatan: ${this.customer.note.trim() || '-'}`
            );
            return lines.join('\n');
        },

        formatRp(num) {
            return 'Rp' + Number(num || 0).toLocaleString('id-ID');
        },

        statusLabel(status) {
            if (status === 'ready') return 'Ready';
            if (status === 'preorder') return 'Pre-Order';
            return 'Habis';
        },

        productSvg(kind) {
            const c = '#9A3412';
            const a = '#D97706';
            const map = {
                bokor: `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><path d="M4 10h16c0 4.5-3.5 8-8 8s-8-3.5-8-8Z"/><path d="M8 18h8l1 2H7l1-2Z"/><path d="M7 10c1-2 2.5-2 5-2s4 0 5 2" stroke="${a}"/></svg>`,
                dulang: `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><path d="M3 11h18l-2 3H5l-2-3Z"/><path d="M9 14v4M15 14v4M7 18h10"/><circle cx="12" cy="8" r="2" stroke="${a}"/></svg>`,
                sangku: `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><path d="M7 8h10l-1 9a4 4 0 0 1-8 0L7 8Z"/><path d="M9 5h6"/><path d="M16 10l4-4" stroke="${a}"/></svg>`,
                pedupaan: `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><path d="M6 12h12l-1.5 6h-9L6 12Z"/><path d="M9 8c0-2 2-2 2-4M13 8c0-2 2-2 2-4" stroke="${a}"/></svg>`,
                kerucut: `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><path d="M12 5l6 13H6l6-13Z"/><path d="M12 2v1" stroke="${a}"/></svg>`,
                kain: `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M12 5v14M5 12h14" stroke="${a}"/></svg>`,
            };
            return map[kind] || `<svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.6"><path d="M8 20l3-12M12 20l2-13M16 20l1-10"/><circle cx="14" cy="5" r="1.5" fill="${a}" stroke="none"/></svg>`;
        },

        saveCart() {
            localStorage.setItem('sari_dharma_laravel_cart', JSON.stringify(this.cart));
        },

        updateQty(id, delta) {
            const next = (this.cart[id] || 0) + delta;
            if (next <= 0) delete this.cart[id];
            else this.cart[id] = next;
            this.saveCart();
        },

        removeItem(id) {
            delete this.cart[id];
            this.saveCart();
        },

        openDetail(product) {
            this.detailProduct = product;
            this.detailQty = 1;
        },

        addFromDetail() {
            if (!this.detailProduct) return;
            const id = this.detailProduct.id;
            const name = this.detailProduct.name;
            this.cart[id] = (this.cart[id] || 0) + this.detailQty;
            this.saveCart();
            this.detailProduct = null;
            this.toastMsg = `${name} (${this.detailQty}×) masuk keranjang ✓`;
            setTimeout(() => (this.toastMsg = ''), 2000);
        },

        async copyWa() {
            await navigator.clipboard.writeText(this.waMessage);
            this.copied = true;
            setTimeout(() => (this.copied = false), 1500);
        },

        async sendWa() {
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                await fetch('/api/orders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        ...(token ? { 'X-CSRF-TOKEN': token } : {}),
                    },
                    body: JSON.stringify({
                        customer_name: this.customer.name.trim() || 'Pembeli',
                        delivery_method: this.customer.delivery,
                        address: this.customer.address.trim(),
                        note: this.customer.note.trim(),
                        items: this.cartItems.map((i) => ({ id: i.id, qty: i.qty })),
                    }),
                });
            } catch (_) {}

            const url = `https://wa.me/${this.settings.whatsapp_number}?text=${encodeURIComponent(this.waMessage)}`;
            window.open(url, '_blank');
        },
    };
}
</script>
@endpush
