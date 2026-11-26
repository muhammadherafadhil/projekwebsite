@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-extrabold text-brand-900 mb-6">{{ $item->exists ? 'Edit' : 'Tambah' }} Kategori</h1>
    <form method="POST" action="{{ $item->exists ? route('kategori.update',$item) : route('kategori.store') }}" class="card space-y-4">
        @csrf
        @if($item->exists) @method('PUT') @endif
        <div>
            <label class="label">Nama</label>
            <input name="nama" value="{{ old('nama',$item->nama) }}" class="input" required>
        </div>
        <div>
            <label class="label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="input">{{ old('deskripsi',$item->deskripsi) }}</textarea>
        </div>
        <div class="flex gap-2 justify-end">
            <a href="{{ route('kategori.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection