@extends('layouts.admin')
@section('title','Kategori')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-extrabold text-brand-900">Kategori Pengaduan</h1>
    <a href="{{ route('kategori.create') }}" class="btn-primary">+ Tambah Kategori</a>
</div>

<div class="card !p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-brand-900">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Deskripsi</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($items as $item)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $item->nama }}</td>
                <td class="px-4 py-3 text-slate-600">{{ $item->deskripsi ?? '-' }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('kategori.edit',$item) }}" class="text-blue-600 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('kategori.destroy',$item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection