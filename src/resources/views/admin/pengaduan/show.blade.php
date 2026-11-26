@extends('layouts.admin')
@section('title','Detail Pengaduan')

@section('content')
<a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-slate-500 hover:text-brand-900">← Kembali</a>

<div class="grid lg:grid-cols-3 gap-6 mt-4">
    <div class="lg:col-span-2 space-y-4">
        <div class="card">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <div class="text-xs text-slate-500 font-mono">{{ $pengaduan->kode_tiket }}</div>
                    <h1 class="text-2xl font-extrabold text-brand-900">{{ $pengaduan->judul }}</h1>
                </div>
                <span class="px-3 py-1 rounded-lg border text-xs font-semibold capitalize {{ $pengaduan->status_badge }}">{{ $pengaduan->status }}</span>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm mb-4 text-slate-600">
                <div><span class="text-slate-400">Kategori:</span> {{ $pengaduan->kategori->nama }}</div>
                <div><span class="text-slate-400">Pelapor:</span> {{ $pengaduan->nama_pelapor }}</div>
                <div><span class="text-slate-400">Lokasi:</span> {{ $pengaduan->lokasi ?? '-' }}</div>
                <div><span class="text-slate-400">Dibuat:</span> {{ $pengaduan->created_at->format('d M Y H:i') }}</div>
            </div>
            <div class="border-t pt-3 text-slate-700 whitespace-pre-line">{{ $pengaduan->isi }}</div>
            @if($pengaduan->foto_bukti)
                <img src="{{ asset('storage/'.$pengaduan->foto_bukti) }}" class="mt-4 rounded-lg border max-h-96">
            @endif
        </div>

        <div class="card">
            <h3 class="font-bold text-brand-900 mb-4">Tanggapan ({{ $pengaduan->tanggapans->count() }})</h3>
            @foreach($pengaduan->tanggapans as $t)
                <div class="border-l-4 border-accent-500 pl-3 py-2 mb-3 bg-slate-50 rounded-r">
                    <div class="text-sm font-semibold">{{ $t->user?->name ?? 'Sistem' }} <span class="text-xs text-slate-400">· {{ $t->created_at->diffForHumans() }}</span></div>
                    <div class="text-slate-700">{{ $t->isi }}</div>
                </div>
            @endforeach
            <form method="POST" action="{{ route('admin.pengaduan.tanggapi', $pengaduan) }}" class="mt-3 space-y-2">
                @csrf
                <textarea name="isi" rows="3" class="input" placeholder="Tulis tanggapan..." required></textarea>
                <button class="btn-primary text-sm">Kirim Tanggapan</button>
            </form>
        </div>
    </div>

    <div class="space-y-4">
        <div class="card">
            <h3 class="font-bold text-brand-900 mb-3">Aksi Cepat</h3>
            @if($pengaduan->status === 'dikirim')
                <form method="POST" action="{{ route('admin.pengaduan.verifikasi', $pengaduan) }}" class="mb-2">
                    @csrf <button class="btn-primary w-full text-sm">✓ Verifikasi</button>
                </form>
                <button onclick="document.getElementById('tolakForm').classList.toggle('hidden')" class="btn-ghost w-full text-sm !border-red-500 !text-red-600">✕ Tolak Pengaduan</button>
                <form id="tolakForm" method="POST" action="{{ route('admin.pengaduan.tolak', $pengaduan) }}" class="hidden mt-2 space-y-2">
                    @csrf
                    <textarea name="alasan_penolakan" rows="2" class="input text-sm" placeholder="Alasan penolakan..." required></textarea>
                    <button class="bg-red-600 text-white px-3 py-2 rounded-lg text-sm w-full">Konfirmasi Tolak</button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan) }}" class="mt-4 space-y-2">
                @csrf
                <label class="label text-sm">Ubah Status</label>
                <select name="status" class="input">
                    @foreach(['dikirim','diverifikasi','diproses','selesai','ditolak'] as $s)
                        <option value="{{ $s }}" @selected($pengaduan->status==$s) class="capitalize">{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn-primary w-full text-sm">Simpan Status</button>
            </form>
        </div>
    </div>
</div>
@endsection