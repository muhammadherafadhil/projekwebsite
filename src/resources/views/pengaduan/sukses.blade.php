@extends('layouts.public')
@section('title','Pengaduan Terkirim')

@section('content')
<div class="max-w-xl mx-auto text-center">
    <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 flex items-center justify-center mb-6">
        <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="text-3xl font-extrabold text-brand-900 mb-2">Pengaduan Berhasil Dikirim!</h1>
    <p class="text-slate-600 mb-8">Simpan kode tiket berikut untuk melacak status pengaduan Anda.</p>

    <div class="card text-center">
        <div class="text-sm text-slate-500 font-semibold mb-1">KODE TIKET</div>
        <div class="text-3xl font-extrabold text-accent-500 tracking-wide mb-4">{{ $pengaduan->kode_tiket }}</div>
        <a href="{{ route('pengaduan.public.detail', $pengaduan->kode_tiket) }}" class="btn-primary">Lihat Detail Pengaduan</a>
    </div>
    <div class="mt-6">
        <a href="{{ route('home') }}" class="text-slate-500 hover:text-brand-900 text-sm">← Kembali ke Beranda</a>
    </div>
</div>
@endsection