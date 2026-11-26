@extends('layouts.admin')
@section('title','Kelola User')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-extrabold text-brand-900">Kelola User (Admin & Petugas)</h1>
    <a href="{{ route('users.create') }}" class="btn-primary">+ Tambah User</a>
</div>

<div class="card !p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-brand-900">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Email</th>
                <th class="text-left px-4 py-3">Role</th>
                <th class="text-right px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($items as $item)
            <tr>
                <td class="px-4 py-3 font-semibold">{{ $item->name }}</td>
                <td class="px-4 py-3">{{ $item->email }}</td>
                <td class="px-4 py-3"><span class="px-2 py-1 rounded bg-slate-100 text-xs font-semibold capitalize">{{ $item->role }}</span></td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('users.edit',$item) }}" class="text-blue-600 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('users.destroy',$item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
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