@extends('layouts.app')
@section('title','Login Petugas')

@section('body')
<div class="min-h-screen grid md:grid-cols-2">
    <div class="bg-brand-900 text-white p-10 flex flex-col justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-accent-500 flex items-center justify-center font-extrabold">SP</div>
            <div class="font-bold">Sistem Pengaduan Mahasiswa</div>
        </div>
        <div>
            <h2 class="text-4xl font-extrabold leading-tight mb-4">Panel Petugas & Admin</h2>
            <p class="text-slate-300">Kelola pengaduan mahasiswa, kirim tanggapan, dan pantau tindak lanjut secara transparan.</p>
        </div>
        <div class="text-xs text-slate-400">© {{ date('Y') }} Proyek UAS Pemrograman Web</div>
    </div>
    <div class="p-10 flex items-center justify-center">
        <form method="POST" action="{{ route('login') }}" class="w-full max-w-sm space-y-5">
            @csrf
            <h1 class="text-2xl font-extrabold text-brand-900">Masuk ke Dashboard</h1>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-3 py-2 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input" required autofocus>
            </div>
            <div>
                <label class="label">Password</label>
                <input type="password" name="password" class="input" required>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="w-4 h-4 accent-orange-500"> Ingat saya
            </label>
            <button class="btn-primary w-full">Masuk</button>
            <div class="text-center text-sm text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-900">← Kembali ke beranda</a>
            </div>
        </form>
    </div>
</div>
@endsection