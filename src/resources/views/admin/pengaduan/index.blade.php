@extends('layouts.admin')
@section('title','Daftar Pengaduan')

@section('content')
<div class="flex justify-between items-center mb-6 flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-brand-900">Daftar Pengaduan</h1>
        <p class="text-slate-600">Kelola semua pengaduan yang masuk.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Cari kode/judul..." class="input !w-56">
        <select name="status" class="input !w-40">
            <option value="">Semua Status</option>
            @foreach(['dikirim','diverifikasi','diproses','selesai','ditolak'] as $s)
                <option value="{{ $s }}" @selected(request('status')==$s) class="capitalize">{{ $s }}</option>
            @endforeach
        </select>
        <button class="btn-primary">Cari</button>
    </form>
</div>

<div class="card !p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-brand-900">
            <tr>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Judul</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-left px-4 py-3">Pelapor</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($pengaduans as $p)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-mono text-xs">{{ $p->kode_tiket }}</td>
                <td class="px-4 py-3 font-semibold text-brand-900">{{ $p->judul }}</td>
                <td class="px-4 py-3">{{ $p->kategori->nama }}</td>
                <td class="px-4 py-3">{{ $p->nama_pelapor }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full border text-xs font-semibold capitalize {{ $p->status_badge }}">{{ $p->status }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.pengaduan.show',$p) }}" class="text-accent-600 font-semibold hover:underline">Detail →</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-8 text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pengaduans->links() }}</div>
@endsection