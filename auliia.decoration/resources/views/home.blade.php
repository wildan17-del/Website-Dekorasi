<x-app-layout>
    <x-slot name="title">Beranda - {{ config('app.name') }}</x-slot>

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-stone-900">
        <img src="{{ asset('storage/decorations/hero.jpg') }}" alt="Dekorasi pernikahan"
             class="absolute inset-0 h-full w-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-r from-stone-900/90 via-stone-900/60 to-transparent"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:py-28">
            <div class="max-w-xl">
                <span class="inline-block rounded-full border border-amber-300/40 bg-amber-300/10 px-4 py-1 text-xs font-semibold uppercase tracking-widest text-amber-200">
                    Wedding &amp; Lamaran
                </span>
                <h1 class="mt-5 font-serif text-4xl font-bold leading-tight text-white sm:text-5xl">
                    Wujudkan Dekorasi Impian di Hari Bahagia Anda
                </h1>
                <p class="mt-4 text-base leading-7 text-stone-200">
                    Pilih model dekorasi, tentukan tanggal acara, dan kami yang urus sisanya.
                    {{ $totalDecorations }} model siap dipesan, cek jadwal real-time.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('decorations.index') }}"
                       class="rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-rose-500">
                        Lihat Katalog
                    </a>
                    <a href="#cara-pesan"
                       class="rounded-lg border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        Cara Pesan
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">Kategori Dekorasi</h2>
                <p class="mt-2 text-sm text-stone-500">Pilih sesuai jenis acara Anda.</p>
            </div>
            <a href="{{ route('decorations.index') }}" class="text-sm font-semibold text-rose-600 hover:text-rose-500">Semua &rarr;</a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @forelse ($categories as $category)
                <a href="{{ route('decorations.index', ['kategori' => $category->slug]) }}"
                   class="group rounded-xl border border-stone-200 bg-white p-5 text-center shadow-sm transition hover:-translate-y-1 hover:border-rose-300 hover:shadow-md">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-xl text-rose-600 group-hover:bg-rose-100">
                        &#10047;
                    </div>
                    <div class="mt-3 font-semibold text-stone-800 group-hover:text-rose-700">{{ $category->name }}</div>
                    <div class="mt-1 text-xs text-stone-400">{{ $category->decorations_count }} model</div>
                </a>
            @empty
                <p class="col-span-full text-sm text-stone-400">Belum ada kategori.</p>
            @endforelse
        </div>
    </section>

    {{-- Rekomendasi --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex items-end justify-between">
                <div>
                    <h2 class="font-serif text-2xl font-bold text-stone-900 sm:text-3xl">Rekomendasi Dekorasi</h2>
                    <p class="mt-2 text-sm text-stone-500">Model favorit pelanggan kami.</p>
                </div>
                <a href="{{ route('decorations.index') }}" class="text-sm font-semibold text-rose-600 hover:text-rose-500">Semua &rarr;</a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($recommended as $decoration)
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
                        </div>
                        <div class="p-5">
                            <h3 class="font-semibold text-stone-900 group-hover:text-rose-700">{{ $decoration->name }}</h3>
                            <p class="mt-1 line-clamp-2 text-sm text-stone-500">{{ $decoration->description }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <div class="text-lg font-bold text-rose-600">{{ rp($decoration->price) }}</div>
                                    <div class="text-xs text-stone-400">DP {{ $decoration->dp_percent }}% = {{ rp($decoration->dp_amount) }}</div>
                                </div>
                                <span class="text-sm font-semibold text-stone-700 group-hover:text-rose-600">Detail &rarr;</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara pesan --}}
    <section id="cara-pesan" class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <h2 class="text-center font-serif text-2xl font-bold text-stone-900 sm:text-3xl">Cara Pesan</h2>
        <div class="mt-10 grid gap-6 sm:grid-cols-3">
            <div class="rounded-xl border border-stone-200 bg-white p-6 text-center shadow-sm">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 font-bold text-white">1</div>
                <h3 class="mt-4 font-semibold text-stone-900">Pilih Model &amp; Tanggal</h3>
                <p class="mt-2 text-sm text-stone-500">Tentukan dekorasi dan tanggal acara yang masih kosong di kalender kami.</p>
            </div>
            <div class="rounded-xl border border-stone-200 bg-white p-6 text-center shadow-sm">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 font-bold text-white">2</div>
                <h3 class="mt-4 font-semibold text-stone-900">Konfirmasi Admin</h3>
                <p class="mt-2 text-sm text-stone-500">Pesanan dicek dulu. Kalau diterima, tanggal langsung terkunci untuk Anda.</p>
            </div>
            <div class="rounded-xl border border-stone-200 bg-white p-6 text-center shadow-sm">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 font-bold text-white">3</div>
                <h3 class="mt-4 font-semibold text-stone-900">Bayar DP &amp; Upload Bukti</h3>
                <p class="mt-2 text-sm text-stone-500">Transfer DP, upload buktinya, tunggu verifikasi, lalu acara siap jalan.</p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-rose-700">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-4 px-4 py-14 text-center sm:px-6">
            <h2 class="font-serif text-2xl font-bold text-white sm:text-3xl">Siap Pesan Dekorasi?</h2>
            <p class="max-w-xl text-sm text-rose-100">Kuota tanggal terbatas, terutama di musim kawinan. Amankan jadwal Anda sekarang.</p>
            <a href="{{ route('decorations.index') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-rose-700 shadow transition hover:bg-rose-50">
                Mulai Pesan
            </a>
        </div>
    </section>
</x-app-layout>
