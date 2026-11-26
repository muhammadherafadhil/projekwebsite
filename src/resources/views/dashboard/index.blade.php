@extends('layouts.admin')
@section('title','Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-extrabold text-brand-900">Selamat datang, {{ auth()->user()->name }}!</h1>
    <p class="text-slate-600">Ringkasan pengaduan mahasiswa hari ini.</p>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['Total','total',$total,'text-brand-900'],
        ['Dikirim','dikirim',$dikirim,'text-slate-600'],
        ['Diproses','diproses',$diproses,'text-amber-600'],
        ['Selesai','selesai',$selesai,'text-emerald-600'],
    ] as [$label,$k,$v,$color])
    <div class="card">
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ $label }}</div>
        <div class="text-3xl font-extrabold {{ $color }} mt-2">{{ $v }}</div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-bold text-brand-900">Pengaduan Terbaru</h2>
        <a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-accent-600 font-semibold hover:underline">Lihat semua →</a>
    </div>
    <div class="divide-y">
        @forelse($terbaru as $p)
        <a href="{{ route('admin.pengaduan.show', $p) }}" class="flex justify-between items-center py-3 hover:bg-slate-50 px-2 rounded">
            <div>
                <div class="font-semibold text-brand-900">{{ $p->judul }}</div>
                <div class="text-xs text-slate-500">{{ $p->kode_tiket }} · {{ $p->kategori->nama }} · {{ $p->nama_pelapor }}</div>
            </div>
            <span class="px-3 py-1 rounded-full border text-xs font-semibold capitalize {{ $p->status_badge }}">{{ $p->status }}</span>
        </a>
        @empty
        <p class="text-slate-500 text-sm py-6 text-center">Belum ada pengaduan.</p>
        @endforelse
    </div>
</div>
@endsection