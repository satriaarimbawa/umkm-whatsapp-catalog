@extends('layouts.app')

@section('title', 'Masuk — Sari Dharma')
@section('body_class', 'bg-linen text-espresso font-sans antialiased min-h-screen flex items-center justify-center p-4')

@section('content')
<div class="w-full max-w-md" x-data="{ showPass: false }">
    <div class="text-center mb-6">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
            <span class="w-10 h-10 rounded-full bg-terracotta text-white flex items-center justify-center font-serif font-bold text-base">SD</span>
            <span class="font-serif text-xl font-bold text-espresso">Sari Dharma</span>
        </a>
        <p class="text-xs text-espresso/60 mt-1.5">Masuk untuk mengelola katalog atau memantau pesanan Anda</p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_6px_28px_rgba(44,38,33,0.07)]">
        <h1 class="font-serif text-xl font-bold text-espresso">Selamat Datang Kembali</h1>
        <p class="text-xs text-espresso/60 mt-1 mb-5">Masukkan email dan kata sandi akun Anda.</p>

        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-2xl p-3 mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-2xl p-3 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-espresso/75 mb-1.5">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="w-full px-4 py-2.5 bg-linen rounded-xl text-sm text-espresso placeholder:text-espresso/35 focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                >
            </div>

            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-espresso/75">Kata Sandi</label>
                    <a href="{{ url('/forgot-password') }}" class="text-[11.5px] font-semibold text-terracotta hover:underline">Lupa sandi?</a>
                </div>
                <div class="relative">
                    <input
                        id="password"
                        :type="showPass ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-4 py-2.5 pr-16 bg-linen rounded-xl text-sm text-espresso placeholder:text-espresso/35 focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                    >
                    <button
                        type="button"
                        @click="showPass = !showPass"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-espresso/55 hover:text-terracotta"
                        x-text="showPass ? 'Sembunyi' : 'Lihat'"
                    ></button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs text-espresso/70 cursor-pointer select-none">
                <input type="checkbox" name="remember" class="rounded border-espresso/30 text-terracotta focus:ring-terracotta">
                <span>Ingat saya di perangkat ini</span>
            </label>

            <button type="submit" class="w-full py-3 rounded-full bg-terracotta hover:bg-[#7C2D12] text-white text-sm font-bold shadow-sm transition">
                Masuk
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-espresso/10 text-center text-xs text-espresso/65">
            Belum punya akun?
            <a href="{{ url('/register') }}" class="font-bold text-terracotta hover:underline">Daftar sekarang</a>
        </div>
    </div>

    <div class="mt-5 text-center">
        <a href="{{ url('/') }}" class="text-xs font-semibold text-espresso/65 hover:text-terracotta">← Kembali ke Katalog Sari Dharma</a>
    </div>
</div>
@endsection
