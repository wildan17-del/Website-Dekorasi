<x-app-layout>
    <x-slot name="title">{{ $decoration->name }} - {{ config('app.name') }}</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <nav class="text-sm text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-rose-600">Beranda</a> /
            <a href="{{ route('decorations.index') }}" class="hover:text-rose-600">Katalog</a> /
            <span class="text-stone-700">{{ $decoration->name }}</span>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-2">
            {{-- Foto --}}
            <div>
                <div class="overflow-hidden rounded-xl border border-stone-200 bg-stone-100">
                    @if ($decoration->image)
                        <img src="{{ asset('storage/'.$decoration->image) }}" alt="{{ $decoration->name }}" class="w-full object-cover">
                    @else
                        <div class="flex aspect-[4/3] items-center justify-center text-stone-400">Tanpa foto</div>
                    @endif
                </div>
                @if ($decoration->images->isNotEmpty())
                    <div class="mt-3 grid grid-cols-4 gap-3">
                        @foreach ($decoration->images as $gallery)
                            <div class="overflow-hidden rounded-lg border border-stone-200">
                                <img src="{{ asset('storage/'.$gallery->image) }}" alt="" class="aspect-square w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('decorations.index', ['kategori' => $decoration->category?->slug]) }}"
                       class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                        {{ $decoration->category->name ?? 'Tanpa kategori' }}
                    </a>
                    @if ($decoration->is_recommended)
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Rekomendasi</span>
                    @endif
                    @if (! $decoration->is_active)
                        <span class="rounded-full bg-stone-200 px-3 py-1 text-xs font-semibold text-stone-600">Nonaktif</span>
                    @endif
                </div>

                <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900">{{ $decoration->name }}</h1>

                <div class="mt-4 rounded-xl border border-rose-100 bg-rose-50 p-5">
                    <div class="text-sm text-rose-700">Harga paket</div>
                    <div class="text-3xl font-bold text-rose-700">{{ rp($decoration->price) }}</div>
                    <div class="mt-2 text-sm text-rose-600">
                        DP {{ $decoration->dp_percent }}% = <strong>{{ rp($decoration->dp_amount) }}</strong> saat pesanan dikonfirmasi
                    </div>
                </div>

                <div class="mt-6 prose prose-stone max-w-none text-sm leading-7 text-stone-600">
                    {!! nl2br(e($decoration->description)) !!}
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('orders.create', $decoration) }}"
                           class="rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-500">
                            Pesan Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-500">
                            Login untuk Pesan
                        </a>
                    @endauth
                    <a href="{{ route('decorations.index') }}"
                       class="rounded-lg border border-stone-300 px-6 py-3 text-sm font-medium text-stone-600 transition hover:bg-stone-50">
                        Lihat Katalog Lain
                    </a>
                </div>

                <ul class="mt-8 space-y-2 border-t border-stone-200 pt-6 text-sm text-stone-500">
                    <li>&#10003; Cek ketersediaan tanggal otomatis saat pesan</li>
                    <li>&#10003; Bisa bayar DP dulu, pelunasan menyusul</li>
                    <li>&#10003; Bukti transfer diverifikasi admin</li>
                </ul>
            </div>
        </div>

        {{-- Terkait --}}
        @if ($related->isNotEmpty())
            <div class="mt-16">
                <h2 class="font-serif text-2xl font-bold text-stone-900">Dekorasi Terkait</h2>
                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('decorations.show', $item) }}" class="group overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg">
                            <div class="aspect-[4/3] overflow-hidden bg-stone-100">
                                @if ($item->image)
                                    <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}" class="h-full w-full object-cover transition group-hover:scale-105">
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-stone-900 group-hover:text-rose-700">{{ $item->name }}</h3>
                                <div class="mt-1 text-sm font-bold text-rose-600">{{ rp($item->price) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
