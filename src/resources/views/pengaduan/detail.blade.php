@extends('layouts.public')
@section('title','Detail Pengaduan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
        <div>
            <div class="text-sm text-slate-500 font-semibold">KODE TIKET</div>
            <div class="text-2xl font-extrabold text-brand-900">{{ $pengaduan->kode_tiket }}</div>
        </div>
        <span class="px-4 py-2 rounded-lg border font-bold text-sm capitalize {{ $pengaduan->status_badge }}">
            {{ $pengaduan->status }}
        </span>
    </div>

    <div class="card mb-6">
        <h1 class="text-2xl font-bold text-brand-900 mb-3">{{ $pengaduan->judul }}</h1>
        <div class="flex flex-wrap gap-4 text-sm text-slate-500 mb-4">
            <span>📂 {{ $pengaduan->kategori->nama }}</span>
            <span>👤 {{ $pengaduan->nama_pelapor }}</span>
            @if($pengaduan->lokasi) <span>📍 {{ $pengaduan->lokasi }}</span> @endif
            <span>🕒 {{ $pengaduan->created_at->format('d M Y H:i') }}</span>
        </div>
        <div class="prose max-w-none text-slate-700 whitespace-pre-line">{{ $pengaduan->isi }}</div>

        @if($pengaduan->foto_bukti)
            <div class="mt-4">
                <div class="label">Foto Bukti</div>
                <img src="{{ asset('storage/'.$pengaduan->foto_bukti) }}" class="rounded-lg max-h-96 border">
            </div>
        @endif

        @if($pengaduan->status === 'ditolak' && $pengaduan->alasan_penolakan)
            <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="font-bold text-red-800 mb-1">Alasan Penolakan</div>
                <div class="text-red-700">{{ $pengaduan->alasan_penolakan }}</div>
            </div>
        @endif
    </div>

    <div class="card mb-6">
        <h2 class="font-bold text-brand-900 mb-4">Timeline Status</h2>
        <div class="space-y-4">
            @php
                $steps = [
                    ['dikirim','Dikirim','Pengaduan diajukan'],
                    ['diverifikasi','Diverifikasi','Tim memeriksa kelengkapan'],
                    ['diproses','Diproses','Sedang ditangani pihak terkait'],
                    ['selesai','Selesai','Pengaduan telah diselesaikan'],
                ];
                $order = array_column($steps, 0);
                $curIdx = array_search($pengaduan->status, $order);
            @endphp
            @foreach($steps as $i => [$key,$title,$desc])
                @php $active = $pengaduan->status !== 'ditolak' && $curIdx !== false && $i <= $curIdx; @endphp
                <div class="flex gap-4 items-start">
                    <div class="w-8 h-8 shrink-0 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $active ? 'bg-accent-500 text-white' : 'bg-slate-200 text-slate-500' }}">
                        {{ $i+1 }}
                    </div>
                    <div>
                        <div class="font-semibold {{ $active ? 'text-brand-900' : 'text-slate-400' }}">{{ $title }}</div>
                        <div class="text-sm text-slate-500">{{ $desc }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2 class="font-bold text-brand-900 mb-4">Tanggapan Petugas</h2>
        @forelse($pengaduan->tanggapans as $t)
            <div class="border-l-4 border-accent-500 pl-4 py-2 mb-3 bg-slate-50 rounded-r-lg">
                <div class="text-sm font-semibold text-brand-900">{{ $t->user?->name ?? 'Petugas' }}</div>
                <div class="text-xs text-slate-500 mb-2">{{ $t->created_at->format('d M Y H:i') }}</div>
                <div class="text-slate-700">{{ $t->isi }}</div>
            </div>
        @empty
            <p class="text-slate-500 text-sm">Belum ada tanggapan.</p>
        @endforelse
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('home') }}" class="text-slate-500 hover:text-brand-900 text-sm">← Kembali ke Beranda</a>
    </div>
</div>
@endsection