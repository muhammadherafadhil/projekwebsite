@extends('layouts.app')
@section('body')
<header class="bg-brand-900 text-white">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-accent-500 flex items-center justify-center font-extrabold text-lg">SP</div>
            <div>
                <div class="font-bold text-sm tracking-wide">SISTEM PENGADUAN</div>
                <div class="text-xs text-slate-300">Aspirasi Mahasiswa</div>
            </div>
        </a>
        <nav class="flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-accent-500">Beranda</a>
            <a href="{{ route('pengaduan.public.create') }}" class="hover:text-accent-500">Buat Pengaduan</a>
            <a href="{{ route('lacak') }}" class="hover:text-accent-500">Lacak</a>
            <a href="{{ route('login') }}" class="btn-primary !py-2 !px-4 text-sm">Login Petugas</a>
        </nav>
    </div>
</header>

@if(session('success'))
    <div class="max-w-6xl mx-auto px-6 mt-4">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
    <div class="max-w-6xl mx-auto px-6 mt-4">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    </div>
@endif

<main class="max-w-6xl mx-auto px-6 py-10">
    @yield('content')
</main>

<footer class="bg-brand-900 text-slate-300 text-sm py-8 mt-16">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between gap-4">
        <div>© {{ date('Y') }} Sistem Pengaduan dan Aspirasi Mahasiswa — Proyek UAS</div>
        <div>Dibangun dengan Laravel & MySQL</div>
    </div>
</footer>
@endsection