@extends('layouts.public')
@section('title','Beranda — Pengaduan Mahasiswa')

@section('content')
<section class="grid md:grid-cols-2 gap-10 items-center">
    <div>
        <span class="inline-block bg-accent-500/10 text-accent-700 text-xs font-bold px-3 py-1 rounded-full mb-4">
            SUARA MAHASISWA, PERUBAHAN KAMPUS
        </span>
        <h1 class="text-5xl font-extrabold text-brand-900 leading-tight mb-6">
            Sampaikan Pengaduan,<br>
            <span class="text-accent-500">Pantau Tindak Lanjut.</span>
        </h1>
        <p class="text-slate-600 text-lg mb-8">
            Sistem terpusat untuk pengaduan dan aspirasi mahasiswa. Tidak perlu login — cukup isi form, dapatkan nomor tiket, dan lacak status secara transparan.
        </p>
        <div class="flex gap-3 flex-wrap">
            <a href="{{ route('pengaduan.public.create') }}" class="btn-primary">Buat Pengaduan →</a>
            <a href="{{ route('lacak') }}" class="btn-ghost">Lacak Pengaduan</a>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-10 pt-8 border-t border-slate-200">
            <div>
                <div class="text-3xl font-extrabold text-brand-900">{{ $total }}</div>
                <div class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Total Pengaduan</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-accent-500">{{ $diproses }}</div>
                <div class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Sedang Diproses</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-emerald-600">{{ $selesai }}</div>
                <div class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Selesai</div>
            </div>
        </div>
    </div>

    <div class="relative">
        <div class="absolute -top-4 -left-4 w-32 h-32 bg-accent-500 rounded-2xl opacity-20"></div>
        <div class="absolute -bottom-4 -right-4 w-40 h-40 bg-brand-900 rounded-2xl opacity-10"></div>
        <div class="relative bg-brand-900 rounded-2xl p-8 text-white">
            <h3 class="text-xl font-bold mb-6">Alur 3 Langkah Mudah</h3>
            <div class="space-y-5">
                @foreach ([
                    ['1','Sampaikan','Isi form & lampirkan bukti'],
                    ['2','Kami Proses','Tim verifikasi & tindak lanjut'],
                    ['3','Transparan','Pantau status hingga selesai'],
                ] as [$n,$t,$d])
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 shrink-0 rounded-full bg-accent-500 flex items-center justify-center font-extrabold">{{ $n }}</div>
                    <div>
                        <div class="font-bold">{{ $t }}</div>
                        <div class="text-sm text-slate-300">{{ $d }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="mt-20">
    <h2 class="text-2xl font-bold text-brand-900 mb-2">Kategori Pengaduan</h2>
    <p class="text-slate-600 mb-6">Pengaduan dikelompokkan agar penanganan lebih terarah.</p>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($kategoris as $k)
        <div class="card hover:border-accent-500 hover:shadow-md transition">
            <div class="font-semibold text-brand-900">{{ $k->nama }}</div>
            <div class="text-sm text-slate-500 mt-1">{{ $k->deskripsi ?? 'Kategori pengaduan' }}</div>
        </div>
        @endforeach
    </div>
</section>
@endsection