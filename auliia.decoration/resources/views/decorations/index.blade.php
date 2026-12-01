<x-app-layout>
    <x-slot name="title">Katalog Dekorasi - {{ config('app.name') }}</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
        <div class="flex flex-col gap-2">
            <h1 class="font-serif text-3xl font-bold text-stone-900">Katalog Dekorasi</h1>
            <p class="text-sm text-stone-500">Filter berdasarkan kategori, harga, atau nama model.</p>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('decorations.index') }}"
              class="mt-6 rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <div class="grid gap-4 md:grid-cols-5">
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase text-stone-500" for="q">Pencarian</label>
                    <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama dekorasi..."
                           class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase text-stone-500" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(($filters['kategori'] ?? '') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase text-stone-500" for="harga_min">Harga min</label>
                    <input type="number" id="harga_min" name="harga_min" min="0" step="100000"
                           value="{{ $filters['harga_min'] ?? '' }}" placeholder="0"
                           class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase text-stone-500" for="harga_max">Harga max</label>
                    <input type="number" id="harga_max" name="harga_max" min="0" step="100000"
                           value="{{ $filters['harga_max'] ?? '' }}" placeholder="10000000"
                           class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase text-stone-500" for="urut">Urutkan</label>
                    <select id="urut" name="urut" class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                        <option value="" @selected(empty($filters['urut'] ?? ''))>Rekomendasi dulu</option>
                        <option value="termurah" @selected(($filters['urut'] ?? '') === 'termurah')>Harga termurah</option>
                        <option value="termahal" @selected(($filters['urut'] ?? '') === 'termahal')>Harga termahal</option>
                        <option value="terbaru" @selected(($filters['urut'] ?? '') === 'terbaru')>Terbaru</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex gap-2">
                <button type="submit" class="rounded-lg bg-rose-600 px-5 py-2 text-sm font-semibold text-white hover:bg-rose-500">Terapkan</button>
                <a href="{{ route('decorations.index') }}" class="rounded-lg border border-stone-300 px-5 py-2 text-sm font-medium text-stone-600 hover:bg-stone-50">Reset</a>
            </div>
        </form>

        {{-- Hasil --}}
        <div class="mt-8">
            @if ($decorations->total() > 0)
                <p class="mb-4 text-sm text-stone-500">Menampilkan {{ $decorations->count() }} dari {{ $decorations->total() }} model.</p>
            @endif

            @if ($decorations->isEmpty())
                <div class="rounded-xl border border-dashed border-stone-300 bg-white p-12 text-center">
                    <p class="font-semibold text-stone-700">Dekorasi tidak ditemukan</p>
                    <p class="mt-1 text-sm text-stone-500">Coba ubah filter atau kata kunci pencarian.</p>
                    <a href="{{ route('decorations.index') }}" class="mt-4 inline-block text-sm font-semibold text-rose-600">Reset filter</a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($decorations as $decoration)
                        <a href="{{ route('decorations.show', $decoration) }}"
                           class="group overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg">
                            <div class="relative aspect-[4/3] overflow-hidden bg-stone-100">
                                @if ($decoration->image)
                                    <img src="{{ asset('storage/'.$decoration->image) }}" alt="{{ $decoration->name }}"
                                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-stone-400">Tanpa foto</div>
                                @endif
                                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-rose-700">
                                    {{ $decoration->category->name ?? '-' }}
                                </span>
                                @if ($decoration->is_recommended)
                                    <span class="absolute right-3 top-3 rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-stone-900">Rekomendasi</span>
                                @endif
                            </div>
                            <div class="p-5">
                                <h2 class="font-semibold text-stone-900 group-hover:text-rose-700">{{ $decoration->name }}</h2>
                                <p class="mt-1 line-clamp-2 text-sm text-stone-500">{{ $decoration->description }}</p>
                                <div class="mt-4 flex items-center justify-between">
                                    <div>
                                        <div class="text-lg font-bold text-rose-600">{{ rp($decoration->price) }}</div>
                                        <div class="text-xs text-stone-400">DP {{ $decoration->dp_percent }}%</div>
                                    </div>
                                    <span class="text-sm font-semibold text-stone-700 group-hover:text-rose-600">Detail &rarr;</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $decorations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
