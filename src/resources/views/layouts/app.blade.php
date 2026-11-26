<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Sistem Pengaduan Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: {
                brand: { 900: '#0f172a', 800: '#1e293b', 700: '#334155', 600: '#475569' },
                accent: { 500: '#f97316', 600: '#ea580c', 700: '#c2410c' }
            }}}
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-primary { @apply bg-accent-500 hover:bg-accent-600 text-white font-semibold px-5 py-2.5 rounded-lg transition shadow-sm; }
        .btn-ghost { @apply border border-brand-900 text-brand-900 hover:bg-brand-900 hover:text-white font-semibold px-5 py-2.5 rounded-lg transition; }
        .card { @apply bg-white border border-slate-200 rounded-xl p-6; }
        .input { @apply w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-accent-500 focus:border-accent-500 outline-none transition; }
        .label { @apply block text-sm font-semibold text-brand-900 mb-1.5; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
    @yield('body')
</body>
</html>