@extends('layouts.app')
@section('body')
<div class="min-h-screen flex">
    <aside class="w-64 bg-brand-900 text-white flex flex-col">
        <div class="p-6 border-b border-brand-700">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-accent-500 flex items-center justify-center font-extrabold">SP</div>
                <div>
                    <div class="font-bold text-sm">PENGADUAN</div>
                    <div class="text-xs text-slate-400">Dashboard</div>
                </div>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-1 text-sm">
            @php
                $items = [
                    ['dashboard','Dashboard','M3 12l9-9 9 9M5 10v10h14V10'],
                    ['admin.pengaduan.index','Pengaduan','M3 5h18M3 12h18M3 19h18'],
                    ['admin.laporan','Laporan','M9 17v-6h6v6M5 3h14v18H5z'],
                ];
                if(auth()->user()->isAdmin()){
                    $items[] = ['kategori.index','Kategori','M4 6h16M4 12h16M4 18h7'];
                    $items[] = ['users.index','Kelola User','M16 21v-2a4 4 0 00-8 0v2M12 3a4 4 0 100 8 4 4 0 000-8z'];
                }
            @endphp
            @foreach($items as [$route,$label,$icon])
                @php $active = request()->routeIs($route) || request()->routeIs(str_replace('.index','.*',$route)); @endphp
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition
                          {{ $active ? 'bg-accent-500 text-white font-semibold' : 'text-slate-300 hover:bg-brand-800' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="{{ $icon }}" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="p-4 border-t border-brand-700">
            <div class="text-sm mb-2">
                <div class="font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-xs text-slate-400 capitalize">{{ auth()->user()->role }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-xs text-slate-400 hover:text-accent-500">Keluar →</button>
            </form>
        </div>
    </aside>
    <main class="flex-1 p-8 bg-slate-50">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@endsection