@extends('layouts.app')

@section('title', ($settings->store_name ?? 'Sari Dharma') . ' — Dupa & Sarana Sembahyang Hindu Bali')
@section('body_class', 'bg-linen text-espresso font-sans antialiased min-h-screen scroll-smooth')

@php
    $storeWa = $settings->whatsapp_number ?? '6281234567890';
    $storeName = $settings->store_name ?? 'Sari Dharma';
    $storeAddr = $settings->address ?? 'Denpasar, Bali';
    $storeHours = $settings->opening_hours ?? '07.00 – 21.00 WITA';
    $highlightItems = (isset($highlights) && count($highlights) > 0) ? $highlights : [
        ['tag' => 'Best Seller • Dupa', 'name' => 'Dupa Harum Cendana', 'unit' => 'Dijual per Bal (800g / ±400 batang)', 'desc' => 'Abu dingin, wangi lembut tahan lama untuk sembahyang harian dan rahinan.', 'price' => 60000],
        ['tag' => 'Ukir Khas Bali • Bokor', 'name' => 'Bokor Kuningan Ukir', 'unit' => 'Dijual per Pcs (Diameter 25 cm)', 'desc' => 'Bahan kuningan tebal berkualitas, kokoh dan mudah dibersihkan.', 'price' => 185000],
        ['tag' => 'Siap Hari Raya • Dulang', 'name' => 'Dulang Fiber Ukir Emas', 'unit' => 'Dijual per Pcs (Diameter 35 cm)', 'desc' => 'Ringan, anti-rayap, tampil mewah untuk banten otonan maupun Galungan.', 'price' => 140000],
    ];
@endphp

@section('content')
<div x-data="landingApp(@js($storeWa), @js($highlightItems))" class="min-h-screen flex flex-col">

    {{-- Minimalist Sticky Navbar + Mobile Menu --}}
    <nav class="sticky top-0 z-30 bg-linen/90 backdrop-blur-md border-b border-espresso/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-full bg-terracotta text-white flex items-center justify-center font-serif font-bold text-base">
                    SD
                </div>
                <div>
                    <span class="font-serif font-bold text-base sm:text-lg text-espresso block leading-none">{{ $storeName }}</span>
                    <span class="text-[10.5px] text-espresso/60 hidden sm:block">{{ $storeAddr }} • {{ $storeHours }}</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-6 text-xs font-semibold text-espresso/75">
                <a href="#kategori" class="hover:text-terracotta transition">Kategori</a>
                <a href="#aroma" class="hover:text-terracotta transition">Pilih Aroma</a>
                <a href="#simulasi" class="hover:text-terracotta transition">Simulasi Paket</a>
                <a href="#faq" class="hover:text-terracotta transition">FAQ</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ url('/login') }}" class="hidden sm:inline-block text-xs font-semibold text-espresso/70 hover:text-terracotta px-3 py-2 rounded-full transition">
                    Masuk
                </a>
                <a href="{{ url('/katalog') }}" class="px-4 py-2 rounded-full bg-terracotta hover:bg-[#7C2D12] text-white text-xs font-bold shadow-sm transition">
                    Buka Katalog →
                </a>
                <button type="button" @click="mobileMenu = !mobileMenu" class="md:hidden w-9 h-9 rounded-full bg-white flex items-center justify-center text-espresso shadow-xs" aria-label="Menu">
                    <span x-text="mobileMenu ? '✕' : '☰'" class="text-sm font-bold"></span>
                </button>
            </div>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div x-cloak x-show="mobileMenu" x-transition class="md:hidden bg-white border-b border-espresso/10 px-4 py-3 space-y-2 text-xs font-semibold">
            <a href="#kategori" @click="mobileMenu = false" class="block py-1.5 text-espresso/80">Kategori Produk</a>
            <a href="#aroma" @click="mobileMenu = false" class="block py-1.5 text-espresso/80">Rekomendasi Aroma Dupa</a>
            <a href="#simulasi" @click="mobileMenu = false" class="block py-1.5 text-espresso/80">Simulasi Paket Rahinan</a>
            <a href="#faq" @click="mobileMenu = false" class="block py-1.5 text-espresso/80">FAQ</a>
            <a href="{{ url('/login') }}" class="block py-1.5 text-terracotta">Masuk / Admin →</a>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 sm:pt-12 pb-10 w-full">
        <div class="rounded-3xl bg-gradient-to-br from-[#EFE7DC] via-[#F4E6D4] to-[#EAD3B8] p-6 sm:p-10 lg:p-12 shadow-[0_8px_32px_rgba(44,38,33,0.07)] grid lg:grid-cols-12 gap-8 items-center relative overflow-hidden">
            <div class="lg:col-span-7 relative z-10">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-wider uppercase text-terracotta bg-white/80 px-3.5 py-1 rounded-full mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    Siap Melayani Kebutuhan Rahinan &amp; Harian
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-bold text-espresso leading-tight">
                    Dupa Wangi &amp; Sarana Sembahyang <span class="italic text-terracotta">Berkualitas</span> untuk Setiap Upacara.
                </h1>
                <p class="text-sm sm:text-base text-espresso/75 mt-4 leading-relaxed max-w-xl">
                    Dari dupa cendana abu dingin, bokor kuningan ukir Bali, hingga perlengkapan pelinggih. Cek satuan, simulasi kebutuhan rahinan, lalu kirim pesanan rapi langsung ke WhatsApp.
                </p>

                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="{{ url('/katalog') }}" class="px-6 py-3.5 rounded-full bg-terracotta hover:bg-[#7C2D12] text-white text-sm font-bold shadow-md transition">
                        Jelajahi Katalog Produk →
                    </a>
                    <a href="#simulasi" class="px-6 py-3.5 rounded-full bg-white/90 hover:bg-white text-espresso text-sm font-bold shadow-sm transition">
                        Hitung Paket Rahinan
                    </a>
                </div>

                <div class="flex flex-wrap gap-4 mt-6 text-xs font-medium text-espresso/70">
                    <span>✓ Satuan &amp; isi kemasan transparan</span>
                    <span>✓ Ambil di toko atau kirim kurir Bali</span>
                </div>
            </div>

            {{-- Interactive Hero Auto-Slide Carousel --}}
            <div class="lg:col-span-5 relative z-10" @mouseenter="pauseHighlight = true" @mouseleave="pauseHighlight = false">
                <div class="bg-white/95 rounded-3xl p-5 shadow-md">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-saffron">Sorotan Produk</span>
                        <div class="flex items-center gap-1.5">
                            <template x-for="(item, idx) in highlights" :key="idx">
                                <button
                                    type="button"
                                    @click="goToHighlight(idx)"
                                    class="h-2 rounded-full transition-all duration-300"
                                    :class="activeHighlight === idx ? 'w-6 bg-terracotta' : 'w-2 bg-espresso/20'"
                                    :aria-label="'Slide ' + (idx + 1)"
                                ></button>
                            </template>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl">
                        <div
                            class="flex transition-transform duration-500 ease-out"
                            :style="'transform: translateX(-' + (activeHighlight * 100) + '%)'"
                        >
                            <template x-for="(item, idx) in highlights" :key="idx">
                                <div class="w-full shrink-0 bg-linen p-4 min-h-[172px] flex flex-col justify-between">
                                    <div>
                                        <span class="text-[11px] font-semibold text-terracotta" x-text="item.tag"></span>
                                        <h3 class="font-serif text-xl font-bold text-espresso mt-1" x-text="item.name"></h3>
                                        <p class="text-xs text-espresso/65 mt-1" x-text="item.unit"></p>
                                        <p class="text-xs text-espresso/75 mt-2 leading-relaxed" x-text="item.desc"></p>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 mt-3 border-t border-espresso/10">
                                        <strong class="text-lg font-extrabold text-terracotta" x-text="formatRp(item.price)"></strong>
                                        <a href="{{ url('/katalog') }}" class="px-4 py-1.5 rounded-full bg-espresso text-white text-xs font-bold hover:bg-terracotta transition">
                                            Lihat di Katalog →
                                        </a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori Interaktif dengan Preview Produk --}}
    <section id="kategori" class="max-w-6xl mx-auto px-4 sm:px-6 py-8 w-full">
        <div class="flex flex-wrap justify-between items-end gap-3 mb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-saffron">Jelajah Kategori</span>
                <h2 class="font-serif text-2xl font-bold text-espresso mt-1">Klik Kategori untuk Melihat Contoh Produk</h2>
            </div>
            <a href="{{ url('/katalog') }}" class="text-xs font-bold text-terracotta hover:underline">Buka katalog penuh →</a>
        </div>

        <div class="grid sm:grid-cols-3 gap-3.5 mb-4">
            <template x-for="cat in categories" :key="cat.key">
                <button
                    type="button"
                    @click="selectedCat = cat.key"
                    class="text-left rounded-2xl p-5 transition-all"
                    :class="selectedCat === cat.key ? 'bg-espresso text-white shadow-lg -translate-y-0.5' : 'bg-white text-espresso shadow-[0_2px_12px_rgba(44,38,33,0.05)] hover:bg-sand'"
                >
                    <div class="text-[11px] font-bold mb-1" :class="selectedCat === cat.key ? 'text-amber-300' : 'text-saffron'" x-text="cat.label"></div>
                    <h3 class="font-serif text-lg font-bold" x-text="cat.title"></h3>
                    <p class="text-xs mt-1.5 leading-relaxed" :class="selectedCat === cat.key ? 'text-white/80' : 'text-espresso/65'" x-text="cat.desc"></p>
                </button>
            </template>
        </div>

        {{-- Live Preview Produk per Kategori --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="grid sm:grid-cols-3 gap-3">
                <template x-for="item in currentCatItems" :key="item.name">
                    <div class="bg-linen rounded-xl p-3.5 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-serif text-sm font-bold text-espresso" x-text="item.name"></div>
                            <div class="text-[11px] text-espresso/60 mt-0.5" x-text="item.unit"></div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs font-extrabold text-terracotta" x-text="formatRp(item.price)"></div>
                            <a href="{{ url('/katalog') }}" class="text-[10.5px] font-semibold text-espresso/60 hover:text-terracotta">Pesan →</a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- Fitur Interaktif: Pencocok Aroma Dupa --}}
    <section id="aroma" class="max-w-6xl mx-auto px-4 sm:px-6 py-8 w-full">
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-[0_4px_20px_rgba(44,38,33,0.05)] grid lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-6">
                <span class="text-xs font-bold uppercase tracking-wider text-saffron">Bingung Pilih Dupa?</span>
                <h2 class="font-serif text-2xl font-bold text-espresso mt-1">Pilih Suasana Sembahyang Anda</h2>
                <p class="text-xs sm:text-sm text-espresso/65 mt-2 mb-4">Klik kebutuhan di bawah untuk melihat rekomendasi dupa yang paling pas:</p>

                <div class="flex flex-wrap gap-2">
                    <template x-for="mood in moods" :key="mood.key">
                        <button
                            type="button"
                            @click="selectedMood = mood.key"
                            class="px-4 py-2 rounded-full text-xs font-bold transition"
                            :class="selectedMood === mood.key ? 'bg-terracotta text-white shadow-sm' : 'bg-linen text-espresso/75 hover:bg-sand'"
                            x-text="mood.label"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="lg:col-span-6 bg-linen rounded-2xl p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-terracotta">Rekomendasi Untuk Anda</span>
                <h3 class="font-serif text-xl font-bold text-espresso mt-1" x-text="currentMood.product"></h3>
                <p class="text-xs text-espresso/60 mt-0.5" x-text="currentMood.unit"></p>
                <p class="text-xs sm:text-sm text-espresso/75 mt-2.5 leading-relaxed" x-text="currentMood.reason"></p>
                <div class="flex items-center justify-between mt-4 pt-3 border-t border-espresso/10">
                    <strong class="text-base font-extrabold text-terracotta" x-text="formatRp(currentMood.price)"></strong>
                    <a href="{{ url('/katalog') }}" class="px-4 py-2 rounded-full bg-espresso text-white text-xs font-bold hover:bg-terracotta transition">
                        Pilih di Katalog →
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur Interaktif: Simulasi Paket Rahinan + Langsung Order WA --}}
    <section id="simulasi" class="max-w-6xl mx-auto px-4 sm:px-6 py-8 w-full">
        <div class="rounded-3xl bg-gradient-to-br from-[#2C2621] to-[#3E352E] text-white p-6 sm:p-8 shadow-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Simulasi Cepat</span>
                    <h2 class="font-serif text-2xl font-bold mt-1">Hitung Estimasi Belanja Rahinan</h2>
                    <p class="text-xs text-white/70 mt-1">Centang kebutuhan di bawah atau pilih paket cepat, lalu langsung kirim ke WhatsApp.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="applyPreset('harian')" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-xs font-semibold transition">Paket Harian</button>
                    <button type="button" @click="applyPreset('purnama')" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-xs font-semibold transition">Paket Purnama</button>
                    <button type="button" @click="applyPreset('galungan')" class="px-3.5 py-1.5 rounded-full bg-amber-500 text-espresso text-xs font-bold transition">Paket Galungan</button>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                <template x-for="item in simulatorItems" :key="item.id">
                    <div
                        @click="item.selected = !item.selected"
                        class="rounded-2xl p-4 cursor-pointer border transition"
                        :class="item.selected ? 'bg-white/15 border-amber-400' : 'bg-white/5 border-white/10 hover:bg-white/10'"
                    >
                        <div class="flex justify-between items-start gap-2">
                            <div class="font-serif text-sm font-bold" x-text="item.name"></div>
                            <span
                                class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0"
                                :class="item.selected ? 'bg-amber-400 text-espresso' : 'bg-white/15 text-white/50'"
                                x-text="item.selected ? '✓' : '+'"
                            ></span>
                        </div>
                        <div class="text-[11px] text-white/65 mt-1" x-text="item.unit"></div>
                        <div class="text-sm font-extrabold text-amber-300 mt-2" x-text="formatRp(item.price)"></div>
                    </div>
                </template>
            </div>

            <div class="bg-white/10 rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <span class="text-xs text-white/70" x-text="selectedSimItems.length + ' item dipilih'"></span>
                    <div class="text-xl font-extrabold text-amber-300" x-text="'Estimasi Total: ' + formatRp(simTotal)"></div>
                </div>
                <button
                    type="button"
                    @click="sendSimWa()"
                    :disabled="selectedSimItems.length === 0"
                    class="w-full sm:w-auto px-6 py-3 rounded-full bg-wa hover:bg-[#0e7266] disabled:opacity-40 text-white text-xs sm:text-sm font-bold transition"
                >
                    Pesan Paket Ini via WhatsApp →
                </button>
            </div>
        </div>
    </section>

    {{-- FAQ Interaktif --}}
    <section id="faq" class="max-w-3xl mx-auto px-4 sm:px-6 py-8 w-full">
        <h2 class="font-serif text-2xl font-bold text-espresso text-center mb-6">Pertanyaan yang Sering Ditanyakan</h2>

        <div class="space-y-2.5">
            <div class="bg-white rounded-2xl p-4 shadow-xs">
                <button type="button" @click="openFaq = openFaq === 1 ? 0 : 1" class="w-full flex justify-between items-center text-left text-sm font-bold text-espresso">
                    <span>Apakah bisa pesan dupa dalam jumlah banyak (bal / banjar)?</span>
                    <span x-text="openFaq === 1 ? '−' : '+'" class="text-terracotta font-bold"></span>
                </button>
                <p x-show="openFaq === 1" class="text-xs text-espresso/70 mt-2 leading-relaxed">
                    Bisa. Di katalog tersedia pilihan kemasan Bal (isi ±400 batang) dan Anda dapat menyesuaikan jumlah pesanan langsung di halaman detail produk.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 shadow-xs">
                <button type="button" @click="openFaq = openFaq === 2 ? 0 : 2" class="w-full flex justify-between items-center text-left text-sm font-bold text-espresso">
                    <span>Apakah melayani pengiriman area Denpasar dan Bali?</span>
                    <span x-text="openFaq === 2 ? '−' : '+'" class="text-terracotta font-bold"></span>
                </button>
                <p x-show="openFaq === 2" class="text-xs text-espresso/70 mt-2 leading-relaxed">
                    Ya, Anda bisa memilih opsi <strong>Kirim Kurir Lokal</strong> saat checkout atau <strong>Ambil Sendiri di Toko</strong> sesuai kenyamanan.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 shadow-xs">
                <button type="button" @click="openFaq = openFaq === 3 ? 0 : 3" class="w-full flex justify-between items-center text-left text-sm font-bold text-espresso">
                    <span>Bagaimana jika ada produk yang statusnya Pre-Order?</span>
                    <span x-text="openFaq === 3 ? '−' : '+'" class="text-terracotta font-bold"></span>
                </button>
                <p x-show="openFaq === 3" class="text-xs text-espresso/70 mt-2 leading-relaxed">
                    Produk Pre-Order (seperti dulang ukir tertentu) tetap bisa dimasukkan ke pesanan WhatsApp, dan admin akan mengonfirmasi estimasi waktu pengerjaannya.
                </p>
            </div>
        </div>
    </section>

    {{-- Floating Quick WhatsApp Chat Widget --}}
    <div class="fixed bottom-5 right-5 z-40">
        <div x-cloak x-show="quickChatOpen" x-transition class="mb-3 w-72 bg-white rounded-2xl p-4 shadow-2xl border border-espresso/10">
            <div class="flex justify-between items-center mb-2">
                <strong class="font-serif text-sm text-espresso">Tanya Admin Sari Dharma</strong>
                <button type="button" @click="quickChatOpen = false" class="text-xs text-espresso/50">✕</button>
            </div>
            <p class="text-[11.5px] text-espresso/65 mb-2.5">Tulis pertanyaan singkat, langsung terhubung ke WhatsApp toko:</p>
            <textarea x-model="quickQuestion" rows="2" placeholder="Contoh: Kak, dupa cendana 2 bal ready?" class="w-full p-2.5 bg-linen rounded-xl text-xs focus:outline-none mb-2.5"></textarea>
            <button type="button" @click="sendQuickChat()" class="w-full py-2 rounded-full bg-wa text-white text-xs font-bold">
                Kirim ke WhatsApp →
            </button>
        </div>

        <button
            type="button"
            @click="quickChatOpen = !quickChatOpen"
            class="px-4 py-3 rounded-full bg-wa hover:bg-[#0e7266] text-white text-xs font-bold shadow-xl flex items-center gap-2 transition"
        >
            <span>💬</span>
            <span>Tanya WA</span>
        </button>
    </div>

    {{-- Footer --}}
    <footer class="mt-auto bg-espresso text-white py-10 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <div class="font-serif text-lg font-bold">Sari Dharma — Dupa &amp; Sarana Sembahyang</div>
                <p class="text-xs text-amber-200/80 mt-0.5">Denpasar, Bali • Buka setiap hari 07.00 – 21.00 WITA</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ url('/katalog') }}" class="px-5 py-2.5 rounded-full bg-wa hover:bg-[#0e7266] text-white text-xs font-bold transition">
                    Buka Katalog →
                </a>
                <a href="{{ url('/admin') }}" class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">
                    Admin
                </a>
            </div>
        </div>
    </footer>
</div>
@endsection

@push('scripts')
<script>
function landingApp(waNumber = '6281234567890', initialHighlights = []) {
    return {
        waNumber: waNumber,
        mobileMenu: false,
        openFaq: 1,
        activeHighlight: 0,
        pauseHighlight: false,
        highlightTimer: null,
        selectedCat: 'dupa',
        selectedMood: 'lembut',
        quickChatOpen: false,
        quickQuestion: '',

        init() {
            this.startAutoSlide();
        },

        startAutoSlide() {
            clearInterval(this.highlightTimer);
            this.highlightTimer = setInterval(() => {
                if (!this.pauseHighlight) {
                    this.activeHighlight = (this.activeHighlight + 1) % this.highlights.length;
                }
            }, 4000);
        },

        goToHighlight(idx) {
            this.activeHighlight = idx;
            this.startAutoSlide();
        },

        highlights: initialHighlights,

        categories: [
            { key: 'dupa', label: '01 • Dupa & Kemenyan', title: 'Dupa Batang & Kerucut', desc: 'Aroma cendana, gaharu, hingga menyan madu kemasan pack maupun bal.' },
            { key: 'bokor', label: '02 • Bokor & Dulang', title: 'Wadah Sarana Upacara', desc: 'Bokor kuningan ukir, dulang fiber, serta sangku tempat tirta.' },
            { key: 'pelengkap', label: '03 • Pelengkap', title: 'Pedupaan & Kain Poleng', desc: 'Pedupaan tanah liat tahan panas dan kain poleng saput pelinggih.' },
        ],

        catPreviewMap: {
            dupa: [
                { name: 'Dupa Harum Cendana', unit: '1 Bal (800g)', price: 60000 },
                { name: 'Dupa Gaharu Wangi Halus', unit: '1 Pack (200g)', price: 18000 },
                { name: 'Dupa Kerucut Menyan', unit: '1 Toples (50 pcs)', price: 25000 },
            ],
            bokor: [
                { name: 'Bokor Kuningan Ukir', unit: '1 Pcs (25 cm)', price: 185000 },
                { name: 'Dulang Fiber Ukir Emas', unit: '1 Pcs (35 cm)', price: 140000 },
                { name: 'Sangku + Gayung', unit: '1 Set Kuningan', price: 125000 },
            ],
            pelengkap: [
                { name: 'Pedupaan Tanah Liat', unit: '1 Pcs (12 cm)', price: 35000 },
                { name: 'Kain Poleng Saput', unit: '1 Lembar (1 meter)', price: 45000 },
            ],
        },

        moods: [
            { key: 'lembut', label: 'Wangi Lembut (Dalam Rumah)' },
            { key: 'tahan', label: 'Wangi Kuat & Tahan Lama' },
            { key: 'khidmat', label: 'Nuansa Pura / Menyan' },
        ],

        moodMap: {
            lembut: { product: 'Dupa Gaharu Wangi Halus', unit: 'Per Pack (200g / ±100 batang)', reason: 'Asapnya lembut dan tidak perih di mata, sangat nyaman untuk meja sembahyang dalam ruangan.', price: 18000 },
            tahan: { product: 'Dupa Harum Cendana', unit: 'Per Bal (800g / ±400 batang)', reason: 'Aroma cendana klasik yang tahan lama untuk merajan maupun area terbuka saat Purnama/Tilem.', price: 60000 },
            khidmat: { product: 'Dupa Kerucut Menyan Madu', unit: 'Per Toples (50 kerucut)', reason: 'Memberikan aroma menyan madu yang khidmat dengan durasi nyala ±15 menit per kerucut.', price: 25000 },
        },

        simulatorItems: [
            { id: 1, name: 'Dupa Harum Cendana', unit: '1 Bal (800g)', price: 60000, selected: true },
            { id: 2, name: 'Dupa Gaharu Halus', unit: '1 Pack (200g)', price: 18000, selected: false },
            { id: 3, name: 'Pedupaan Tanah Liat', unit: '1 Pcs (12 cm)', price: 35000, selected: true },
            { id: 4, name: 'Bokor Kuningan Ukir', unit: '1 Pcs (25 cm)', price: 185000, selected: false },
        ],

        get currentCatItems() {
            return this.catPreviewMap[this.selectedCat] || [];
        },

        get currentMood() {
            return this.moodMap[this.selectedMood];
        },

        get selectedSimItems() {
            return this.simulatorItems.filter((i) => i.selected);
        },

        get simTotal() {
            return this.selectedSimItems.reduce((s, i) => s + i.price, 0);
        },

        formatRp(n) {
            return 'Rp' + Number(n || 0).toLocaleString('id-ID');
        },

        applyPreset(type) {
            const presets = {
                harian: [2, 3],
                purnama: [1, 3],
                galungan: [1, 2, 3, 4],
            };
            const ids = presets[type] || [];
            this.simulatorItems.forEach((item) => {
                item.selected = ids.includes(item.id);
            });
        },

        sendSimWa() {
            if (this.selectedSimItems.length === 0) return;
            const lines = ['Om Swastiastu, saya mau pesan paket estimasi dari Sari Dharma:', ''];
            this.selectedSimItems.forEach((item, idx) => {
                lines.push(`${idx + 1}. ${item.name} (${item.unit}) = ${this.formatRp(item.price)}`);
            });
            lines.push('', `Total Estimasi: ${this.formatRp(this.simTotal)}`);
            window.open(`https://wa.me/${this.waNumber}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank');
        },

        sendQuickChat() {
            const msg = this.quickQuestion.trim() || 'Om Swastiastu, saya mau tanya stok produk Sari Dharma.';
            window.open(`https://wa.me/${this.waNumber}?text=${encodeURIComponent(msg)}`, '_blank');
        },
    };
}
</script>
@endpush
