@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — Sari Dharma')
@section('body_class', 'bg-linen text-espresso font-sans antialiased min-h-screen flex items-center justify-center p-4')

@section('content')
<div class="w-full max-w-md">
    <div class="text-center mb-6">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
            <span class="w-10 h-10 rounded-full bg-terracotta text-white flex items-center justify-center font-serif font-bold text-base">SD</span>
            <span class="font-serif text-xl font-bold text-espresso">Sari Dharma</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_6px_28px_rgba(44,38,33,0.07)]">
        <h1 class="font-serif text-xl font-bold text-espresso">Reset Kata Sandi</h1>
        <p class="text-xs text-espresso/60 mt-1 mb-5">Masukkan email terdaftar Anda, kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>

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

        <form method="POST" action="{{ url('/forgot-password') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-espresso/75 mb-1.5">Email Terdaftar</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@email.com"
                    class="w-full px-4 py-2.5 bg-linen rounded-xl text-sm text-espresso placeholder:text-espresso/35 focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                >
            </div>
            <button type="submit" class="w-full py-3 rounded-full bg-terracotta hover:bg-[#7C2D12] text-white text-sm font-bold shadow-sm transition">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-espresso/10 text-center text-xs text-espresso/65">
            Ingat kata sandinya?
            <a href="{{ url('/login') }}" class="font-bold text-terracotta hover:underline">Kembali ke halaman masuk</a>
        </div>
    </div>
</div>
@endsection
