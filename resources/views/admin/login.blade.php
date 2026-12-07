@extends('layouts.app')

@section('title', 'Login Admin — Sari Dharma')
@section('body_class', 'bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4')

@section('content')
<div class="w-full max-w-sm bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
    <h1 class="text-lg font-bold text-terracotta">Admin Sari Dharma</h1>
    <p class="text-xs text-slate-500 mt-1 mb-5">Masuk untuk kelola stok dupa, harga, dan log order WhatsApp.</p>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ url('/admin/login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Password Admin</label>
            <input
                type="password"
                name="password"
                required
                autofocus
                placeholder="Masukkan password admin"
                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-terracotta"
            >
        </div>
        <button type="submit" class="w-full py-2.5 rounded-xl bg-terracotta hover:bg-[#7C2D12] text-white text-sm font-bold transition">
            Masuk Dashboard
        </button>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ url('/') }}" class="text-xs font-semibold text-terracotta hover:underline">← Kembali ke Katalog</a>
    </div>
</div>
@endsection
