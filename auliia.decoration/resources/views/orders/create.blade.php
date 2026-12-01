<x-app-layout>
    <x-slot name="title">Pesan {{ $decoration->name }} - {{ config('app.name') }}</x-slot>

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <h1 class="font-serif text-3xl font-bold text-stone-900">Form Pemesanan</h1>
        <p class="mt-2 text-sm text-stone-500">Isi data acara Anda. Tanggal akan dicek ketersediaannya secara otomatis.</p>

        <div class="mt-8 grid gap-8 lg:grid-cols-3">
            {{-- Ringkasan --}}
            <aside class="lg:col-span-1">
                <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
                    @if ($decoration->image)
                        <img src="{{ asset('storage/'.$decoration->image) }}" alt="{{ $decoration->name }}" class="aspect-[4/3] w-full object-cover">
                    @endif
                    <div class="p-5">
                        <div class="text-xs font-semibold uppercase text-rose-600">{{ $decoration->category->name ?? '-' }}</div>
                        <h2 class="mt-1 font-semibold text-stone-900">{{ $decoration->name }}</h2>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-stone-500">Harga paket</dt>
                                <dd class="font-bold text-rose-600">{{ rp($decoration->price) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-stone-500">DP ({{ $decoration->dp_percent }}%)</dt>
                                <dd class="font-semibold text-stone-700">{{ rp($decoration->dp_amount) }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-stone-100 pt-2">
                                <dt class="text-stone-500">Sisa setelah DP</dt>
                                <dd class="font-semibold text-stone-700">{{ rp($decoration->price - $decoration->dp_amount) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </aside>

            {{-- Form --}}
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('orders.store') }}" id="form-pesan"
                      class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                    @csrf
                    <input type="hidden" name="decoration_id" value="{{ $decoration->id }}">
                    <input type="hidden" name="date_available" id="date_available" value="0">

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="event_date" class="mb-1 block text-sm font-medium text-stone-700">Tanggal Acara *</label>
                            <input type="date" name="event_date" id="event_date" required
                                   min="{{ now()->format('Y-m-d') }}"
                                   value="{{ old('event_date') }}"
                                   class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                            <p id="tanggal-status" class="mt-2 hidden text-sm"></p>
                            @error('event_date')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="event_location" class="mb-1 block text-sm font-medium text-stone-700">Lokasi Acara *</label>
                            <textarea name="event_location" id="event_location" rows="3" required
                                      placeholder="Contoh: Gedung Serbaguna Muntilan, Jl. Magelang No. 12"
                                      class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">{{ old('event_location') }}</textarea>
                            @error('event_location')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="mb-1 block text-sm font-medium text-stone-700">Catatan Tambahan</label>
                            <textarea name="notes" id="notes" rows="3"
                                      placeholder="Warna dominan, jam mulai acara, permintaan khusus..."
                                      class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 rounded-lg bg-stone-50 p-4 text-xs leading-6 text-stone-500">
                        Pesanan berstatus <strong>Menunggu</strong> dulu. Tanggal baru terkunci setelah admin menerima.
                        Setelah dikonfirmasi, bayar DP {{ rp($decoration->dp_amount) }} lalu upload bukti transfernya.
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="submit" id="btn-submit" disabled
                                class="rounded-lg bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-50">
                            Kirim Pesanan
                        </button>
                        <a href="{{ route('decorations.show', $decoration) }}"
                           class="rounded-lg border border-stone-300 px-6 py-3 text-sm font-medium text-stone-600 transition hover:bg-stone-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const dateInput = document.getElementById('event_date');
            const status = document.getElementById('tanggal-status');
            const availableInput = document.getElementById('date_available');
            const submit = document.getElementById('btn-submit');
            let timer = null;

            function setStatus(ok, message) {
                availableInput.value = ok ? '1' : '0';
                submit.disabled = !ok;
                status.classList.remove('hidden', 'text-emerald-600', 'text-rose-600', 'text-stone-500');
                status.classList.add(ok ? 'text-emerald-600' : 'text-rose-600');
                status.textContent = message;
            }

            dateInput.addEventListener('change', function () {
                const date = dateInput.value;
                if (!date) {
                    submit.disabled = true;
                    status.classList.add('hidden');
                    return;
                }
                status.classList.remove('hidden');
                status.classList.add('text-stone-500');
                status.textContent = 'Mengecek ketersediaan...';

                clearTimeout(timer);
                timer = setTimeout(function () {
                    fetch('{{ route('orders.cek-tanggal') }}?date=' + encodeURIComponent(date))
                        .then(function (res) { return res.json(); })
                        .then(function (data) { setStatus(data.available, data.message); })
                        .catch(function () {
                            setStatus(false, 'Gagal mengecek tanggal, coba lagi.');
                        });
                }, 250);
            });

            document.getElementById('form-pesan').addEventListener('submit', function (e) {
                if (availableInput.value !== '1') {
                    e.preventDefault();
                    setStatus(false, 'Pilih dulu tanggal yang tersedia.');
                }
            });
        })();
    </script>
    @endpush
</x-app-layout>
