@extends('layouts.admin')
@section('title','Laporan')

@section('content')
<div class="flex justify-between items-center mb-6 flex-wrap gap-3">
    <h1 class="text-2xl font-extrabold text-brand-900">Laporan Pengaduan</h1>
    <a href="{{ route('admin.laporan.export') }}" class="btn-primary">⬇ Export CSV</a>
</div>

<form method="GET" class="card mb-4 flex flex-wrap gap-3 items-end">
    <div><label class="label text-sm">Dari</label><input type="date" name="dari" value="{{ request('dari') }}" class="input"></div>
    <div><label class="label text-sm">Sampai</label><input type="date" name="sampai" value="{{ request('sampai') }}" class="input"></div>
    <button class="btn-primary">Filter</button>
</form>

<div class="card !p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-brand-900">
            <tr>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Judul</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($items as $p)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $p->kode_tiket }}</td>
                <td class="px-4 py-3 font-semibold">{{ $p->judul }}</td>
                <td class="px-4 py-3">{{ $p->kategori->nama }}</td>
                <td class="px-4 py-3 capitalize">{{ $p->status }}</td>
                <td class="px-4 py-3">{{ $p->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection