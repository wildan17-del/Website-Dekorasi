<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 antialiased">

{{-- Navbar --}}
<div class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6" x-data="{ open: false }">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-serif text-xl font-bold text-rose-700">
                <span class="text-rose-500">&#10047;</span>
                {{ config('app.name') }}
            </a>

            <div class="hidden items-center gap-6 lg:flex">
                <a href="{{ route('home') }}" class="text-sm font-medium text-stone-600 transition hover:text-rose-700">Beranda</a>
                <a href="{{ route('decorations.index') }}" class="text-sm font-medium text-stone-600 transition hover:text-rose-700">Semua Dekorasi</a>

                <div class="relative" @click.away="open = false">
                    <button @click="open = !open" class="flex items-center gap-1 text-sm font-medium text-stone-600 transition hover:text-rose-700">
                        Kategori
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-show="open" x-transition x-cloak class="absolute left-0 mt-2 w-44 overflow-hidden rounded-md border border-stone-200 bg-white shadow-lg">
                        @foreach ($navCategories as $category)
                            <a href="{{ route('decorations.index', ['kategori' => $category->slug]) }}"
                               class="block px-4 py-2 text-sm text-stone-600 hover:bg-rose-50 hover:text-rose-700">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @auth
                    <a href="{{ route('orders.index') }}" class="text-sm font-medium text-stone-600 transition hover:text-rose-700">Pesanan Saya</a>
                @endauth
            </div>
        </div>

        <div class="hidden items-center gap-3 lg:flex">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">
                        Panel Admin
                    </a>
                @endif
                <div class="relative" x-data="{ userOpen: false }" @click.away="userOpen = false">
                    <button @click="userOpen = !userOpen" class="flex items-center gap-2 text-sm font-medium text-stone-700">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-100 font-semibold text-rose-700">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        {{ auth()->user()->name }}
                    </button>
                    <div x-show="userOpen" x-transition x-cloak class="absolute right-0 mt-2 w-44 overflow-hidden rounded-md border border-stone-200 bg-white shadow-lg">
                        <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-stone-600 hover:bg-rose-50 hover:text-rose-700">Pesanan Saya</a>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-stone-600 hover:bg-rose-50 hover:text-rose-700">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2 text-left text-sm text-stone-600 hover:bg-rose-50 hover:text-rose-700">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600 transition hover:text-rose-700">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">Daftar</a>
            @endauth
        </div>

        {{-- Menu HP --}}
        <button class="lg:hidden" @click="open = !open" aria-label="Menu">
            <svg class="h-6 w-6 text-stone-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
    </nav>

    <div x-show="open" x-cloak class="border-t border-stone-200 bg-white px-4 py-3 lg:hidden">
        <div class="flex flex-col gap-3">
            <a href="{{ route('home') }}" class="text-sm font-medium text-stone-700">Beranda</a>
            <a href="{{ route('decorations.index') }}" class="text-sm font-medium text-stone-700">Semua Dekorasi</a>
            @foreach ($navCategories as $category)
                <a href="{{ route('decorations.index', ['kategori' => $category->slug]) }}" class="text-sm text-stone-600">{{ $category->name }}</a>
            @endforeach
            @auth
                <a href="{{ route('orders.index') }}" class="text-sm font-medium text-stone-700">Pesanan Saya</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-rose-700">Panel Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-stone-700">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-stone-700">Masuk</a>
                <a href="{{ route('register') }}" class="text-sm font-medium text-rose-700">Daftar</a>
            @endauth
        </div>
    </div>
</div>

{{-- Pesan status --}}
@if (session('success') || session('error') || session('status'))
    <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6">
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
        @endif
        @if (session('status'))
            <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">{{ session('status') }}</div>
        @endif
    </div>
@endif

@isset($header)
    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
            {{ $header }}
        </div>
    </header>
@endisset

<main>
    {{ $slot }}
</main>

{{-- Footer --}}
<footer class="mt-16 border-t border-stone-200 bg-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4">
        <div>
            <div class="flex items-center gap-2 font-serif text-lg font-bold text-rose-700">
                <span class="text-rose-500">&#10047;</span> {{ config('app.name') }}
            </div>
            <p class="mt-3 text-sm leading-6 text-stone-500">
                Jasa dekorasi pernikahan dan lamaran untuk hari istimewa Anda.
                Konsultasi gratis, jadwal fleksibel, hasil rapi.
            </p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-stone-900">Katalog</h3>
            <ul class="mt-3 space-y-2 text-sm text-stone-500">
                @foreach ($navCategories->take(5) as $category)
                    <li><a class="hover:text-rose-700" href="{{ route('decorations.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-stone-900">Akun</h3>
            <ul class="mt-3 space-y-2 text-sm text-stone-500">
                <li><a class="hover:text-rose-700" href="{{ route('decorations.index') }}">Katalog Dekorasi</a></li>
                <li><a class="hover:text-rose-700" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                <li><a class="hover:text-rose-700" href="{{ route('login') }}">Masuk</a></li>
                <li><a class="hover:text-rose-700" href="{{ route('register') }}">Daftar</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-stone-900">Hubungi Kami</h3>
            <ul class="mt-3 space-y-2 text-sm text-stone-500">
                <li>WA: 0812-3456-7890</li>
                <li>hello@dekorasiayu.test</li>
                <li>Magelang, Jawa Tengah</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-stone-100 py-5 text-center text-xs text-stone-400">
        &copy; {{ date('Y') }} {{ config('app.name') }}. Semua hak dilindungi.
    </div>
</footer>

@stack('scripts')

</body>
</html>
