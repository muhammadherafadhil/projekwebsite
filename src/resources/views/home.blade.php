@extends('layouts.public')
@section('title','Beranda — Pengaduan Mahasiswa')

@section('content')
{{-- ============ HERO SECTION ============ --}}
<section class="relative overflow-hidden">
    {{-- Dekorasi background --}}
    <div class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-accent-500/10 blur-3xl"></div>
        <div class="absolute top-40 -left-32 h-80 w-80 rounded-full bg-brand-900/5 blur-3xl"></div>
    </div>

    <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
        {{-- Kolom Kiri --}}
        <div class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-accent-500/20 bg-accent-500/5 px-4 py-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-accent-500"></span>
                <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-accent-700">
                    Suara Mahasiswa, Perubahan Kampus
                </span>
            </div>

            <h1 class="mt-6 text-4xl font-black leading-[1.1] tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">
                Sampaikan Pengaduan,
                <span class="relative inline-block text-accent-500">
                    Pantau Tindak Lanjut.
                    <svg class="absolute -bottom-2 left-0 h-3 w-full text-accent-500/40" viewBox="0 0 200 12" fill="none" preserveAspectRatio="none">
                        <path d="M2 9C50 3 150 3 198 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                Sistem terpusat untuk pengaduan dan aspirasi mahasiswa. Tidak perlu login — cukup isi form, dapatkan nomor tiket, dan lacak status secara transparan.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('pengaduan.public.create') }}"
                   class="group inline-flex items-center gap-2 rounded-xl bg-brand-900 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-900/20 transition-all hover:-translate-y-0.5 hover:bg-brand-800 hover:shadow-xl hover:shadow-brand-900/25">
                    Buat Pengaduan
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                <a href="{{ route('lacak') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-brand-900 transition-all hover:border-brand-900 hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                    </svg>
                    Lacak Pengaduan
                </a>
            </div>

            {{-- Statistik --}}
            <div class="mt-12 grid grid-cols-3 divide-x divide-slate-200 rounded-2xl border border-slate-200 bg-white/60 p-1 backdrop-blur">
                <div class="px-4 py-5 text-center sm:px-6">
                    <div class="text-2xl font-black tracking-tight text-brand-900 sm:text-3xl">{{ $total }}</div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-wider text-slate-500 sm:text-xs">Total Pengaduan</div>
                </div>
                <div class="px-4 py-5 text-center sm:px-6">
                    <div class="text-2xl font-black tracking-tight text-accent-500 sm:text-3xl">{{ $diproses }}</div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-wider text-slate-500 sm:text-xs">Sedang Diproses</div>
                </div>
                <div class="px-4 py-5 text-center sm:px-6">
                    <div class="text-2xl font-black tracking-tight text-emerald-600 sm:text-3xl">{{ $selesai }}</div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-wider text-slate-500 sm:text-xs">Selesai</div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Alur 3 Langkah --}}
        <div class="lg:col-span-5">
            <div class="relative">
                {{-- Ornamen sudut --}}
                <div class="absolute -left-3 -top-3 h-24 w-24 rounded-2xl border-2 border-accent-500/30"></div>
                <div class="absolute -bottom-3 -right-3 h-32 w-32 rounded-2xl bg-accent-500/10"></div>

                <div class="relative overflow-hidden rounded-3xl bg-brand-900 p-8 text-white shadow-2xl shadow-brand-900/30">
                    {{-- Pattern titik halus --}}
                    <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 22px 22px;"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold">Alur 3 Langkah Mudah</h3>
                            <span class="rounded-full bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-accent-500">Panduan</span>
                        </div>

                        <div class="mt-7 space-y-6">
                            @foreach ([
                                ['1','Sampaikan','Isi form & lampirkan bukti'],
                                ['2','Kami Proses','Tim verifikasi & tindak lanjut'],
                                ['3','Transparan','Pantau status hingga selesai'],
                            ] as [$n,$t,$d])
                            <div class="group flex items-start gap-4">
                                <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-500 text-base font-black text-brand-900 shadow-lg shadow-accent-500/30">
                                    {{ $n }}
                                </div>
                                <div class="pt-0.5">
                                    <div class="font-bold text-white">{{ $t }}</div>
                                    <div class="mt-0.5 text-sm leading-relaxed text-slate-300/90">{{ $d }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="mt-8 border-t border-white/10 pt-5">
                            <p class="text-xs leading-relaxed text-slate-300/80">
                                Setiap pengaduan tercatat dengan nomor tiket unik dan dapat dilacak kapan saja.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ KATEGORI SECTION ============ --}}
<section class="mt-24">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="h-5 w-1 rounded-full bg-accent-500"></span>
                <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-accent-700">Kategori</span>
            </div>
            <h2 class="mt-2 text-2xl font-black tracking-tight text-brand-900 sm:text-3xl">Kategori Pengaduan</h2>
        </div>
        <p class="max-w-md text-sm leading-relaxed text-slate-600">
            Pengaduan dikelompokkan agar penanganan lebih terarah dan cepat ditindaklanjuti.
        </p>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($kategoris as $k)
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 transition-all duration-300 hover:-translate-y-1 hover:border-accent-500/40 hover:shadow-xl hover:shadow-slate-200/60">
            {{-- Aksen kiri saat hover --}}
            <span class="absolute inset-y-0 left-0 w-1 bg-accent-500 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></span>

            <div class="flex items-start justify-between gap-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-900/5 text-brand-900 transition-colors group-hover:bg-accent-500/10 group-hover:text-accent-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <svg class="h-4 w-4 text-slate-300 transition-all group-hover:translate-x-1 group-hover:text-accent-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>

            <div class="mt-4 font-bold text-brand-900">{{ $k->nama }}</div>
            <div class="mt-1 text-sm leading-relaxed text-slate-500">{{ $k->deskripsi ?? 'Kategori pengaduan' }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- ============ CTA SECTION ============ --}}
<section class="mt-24">
    <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-8 sm:p-12">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-accent-500/10 blur-2xl"></div>
        <div class="relative flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-2xl">
                <h3 class="text-2xl font-black tracking-tight text-brand-900 sm:text-3xl">Punya keluhan atau aspirasi?</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Jangan diamkan. Sampaikan sekarang dan pantau prosesnya secara transparan hingga tuntas.
                </p>
            </div>
            <a href="{{ route('pengaduan.public.create') }}"
               class="group inline-flex shrink-0 items-center gap-2 rounded-xl bg-accent-500 px-6 py-3.5 text-sm font-bold text-brand-900 shadow-lg shadow-accent-500/30 transition-all hover:-translate-y-0.5 hover:bg-accent-400 hover:shadow-xl hover:shadow-accent-500/40">
                Mulai Buat Pengaduan
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection