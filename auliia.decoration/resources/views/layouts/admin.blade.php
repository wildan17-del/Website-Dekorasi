<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-stone-100 text-stone-800 antialiased">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="hidden w-64 shrink-0 flex-col bg-stone-900 text-stone-300 lg:flex" x-data="{ open: true }">
        <div class="flex h-16 items-center gap-2 border-b border-stone-800 px-5 font-serif text-lg font-bold text-white">
            <span class="text-rose-400">&#10047;</span> {{ config('app.name') }}
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
            <div class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-stone-500">Menu</div>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#9632;</span> Dashboard
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#128203;</span> Pesanan
            </a>
            <a href="{{ route('admin.payments.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.payments.*') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#128176;</span> Pembayaran
            </a>
            <a href="{{ route('admin.schedule.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.schedule.*') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#128197;</span> Jadwal &amp; Blokir
            </a>

            <div class="px-3 pb-2 pt-5 text-xs font-semibold uppercase tracking-wider text-stone-500">Data</div>

            <a href="{{ route('admin.decorations.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.decorations.*') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#10047;</span> Model Dekorasi
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#128193;</span> Kategori
            </a>
            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-rose-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
                <span>&#128200;</span> Laporan
            </a>
        </nav>

        <div class="space-y-1 border-t border-stone-800 px-3 py-4 text-sm">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium hover:bg-stone-800 hover:text-white">
                <span>&#127760;</span> Lihat Situs
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 font-medium hover:bg-stone-800 hover:text-white">
                    <span>&#10140;</span> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex h-16 items-center justify-between border-b border-stone-200 bg-white px-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="font-semibold text-stone-900">@yield('title', 'Dashboard')</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden text-stone-500 sm:block">{{ auth()->user()->name }}</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-rose-100 font-bold text-rose-700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')

</body>
</html>
