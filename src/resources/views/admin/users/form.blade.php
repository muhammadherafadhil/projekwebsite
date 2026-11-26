@extends('layouts.admin')
@section('title', $item->exists ? 'Edit User' : 'Tambah User')

@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-extrabold text-brand-900 mb-6">{{ $item->exists ? 'Edit' : 'Tambah' }} User</h1>
    <form method="POST" action="{{ $item->exists ? route('users.update',$item) : route('users.store') }}" class="card space-y-4">
        @csrf
        @if($item->exists) @method('PUT') @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-3 py-2 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif
        <div><label class="label">Nama</label><input name="name" value="{{ old('name',$item->name) }}" class="input" required></div>
        <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email',$item->email) }}" class="input" required></div>
        <div><label class="label">Password {{ $item->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input type="password" name="password" class="input" {{ $item->exists ? '' : 'required' }}></div>
        <div><label class="label">Role</label>
            <select name="role" class="input">
                <option value="petugas" @selected(old('role',$item->role)=='petugas')>Petugas</option>
                <option value="admin" @selected(old('role',$item->role)=='admin')>Admin</option>
            </select>
        </div>
        <div class="flex gap-2 justify-end">
            <a href="{{ route('users.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection