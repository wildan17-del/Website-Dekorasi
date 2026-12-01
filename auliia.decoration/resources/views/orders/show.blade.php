<x-app-layout>
    <x-slot name="title">Pesanan {{ $order->order_code }} - {{ config('app.name') }}</x-slot>

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <nav class="text-sm text-stone-500">
            <a href="{{ route('orders.index') }}" class="hover:text-rose-600">Pesanan Saya</a> /
            <span class="text-stone-700">{{ $order->order_code }}</span>
        </nav>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <h1 class="font-serif text-3xl font-bold text-stone-900">{{ $order->order_code }}</h1>
            <span class="rounded-full px-3 py-1 text-sm font-semibold {{ status_badge($order->status) }}">
                {{ status_label($order->status) }}
            </span>
        </div>

        @if ($order->admin_note)
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <strong>Catatan admin:</strong> {{ $order->admin_note }}
            </div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            {{-- Detail pesanan --}}
            <div class="lg:col-span-2">
                <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="font-semibold text-stone-900">Detail Pesanan</h2>
                    <dl class="mt-4 divide-y divide-stone-100 text-sm">
                        <div class="flex justify-between py-2">
                            <dt class="text-stone-500">Model dekorasi</dt>
                            <dd class="text-right font-medium text-stone-800">
                                <a class="text-rose-600 hover:underline" href="{{ route('decorations.show', $order->decoration) }}">{{ $order->decoration->name ?? '-' }}</a>
                            </dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-stone-500">Kategori</dt>
                            <dd class="text-right font-medium text-stone-800">{{ $order->decoration->category->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-stone-500">Tanggal acara</dt>
                            <dd class="text-right font-medium text-stone-800">{{ $order->event_date->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-stone-500">Lokasi</dt>
                            <dd class="max-w-xs text-right font-medium text-stone-800">{{ $order->event_location }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-stone-500">Catatan</dt>
                            <dd class="max-w-xs text-right font-medium text-stone-800">{{ $order->notes ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between py-2">
                            <dt class="text-stone-500">Dibuat</dt>
                            <dd class="text-right font-medium text-stone-800">{{ $order->created_at->translatedFormat('d F Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Pembayaran --}}
                <div class="mt-6 rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="font-semibold text-stone-900">Riwayat Pembayaran</h2>

                    @if ($order->payments->isEmpty())
                        <p class="mt-3 text-sm text-stone-500">Belum ada pembayaran.</p>
                    @else
                        <ul class="mt-4 space-y-3">
                            @foreach ($order->payments as $payment)
                                <li class="flex flex-wrap items-center gap-3 rounded-lg border border-stone-100 bg-stone-50 p-3">
                                    <img src="{{ $payment->proof_url }}" alt="Bukti"
                                         class="h-14 w-14 rounded-md border border-stone-200 object-cover">
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-semibold text-stone-800">
                                            {{ $payment->type === 'dp' ? 'DP' : 'Pelunasan' }} &middot; {{ rp($payment->amount) }}
                                        </div>
                                        <div class="text-xs text-stone-500">
                                            {{ $payment->created_at->translatedFormat('d M Y H:i') }}
                                            &middot; {{ payment_label($payment->status) }}
                                        </div>
                                    </div>
                                    @if ($payment->status === 'menunggu_verifikasi')
                                        <form method="POST" action="{{ route('payments.destroy', [$order, $payment]) }}"
                                              onsubmit="return confirm('Batalkan pembayaran ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs font-semibold text-rose-600 hover:underline">Batalkan</button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- Upload bukti --}}
                    @if (in_array($order->status, ['dikonfirmasi', 'dp_dibayar'], true))
                        <div class="mt-6 border-t border-stone-100 pt-5">
                            <h3 class="text-sm font-semibold text-stone-900">Upload Bukti Pembayaran</h3>

                            @if ($sisa <= 0)
                                <p class="mt-2 text-sm text-emerald-600">Pesanan sudah lunas. Terima kasih!</p>
                            @else
                                <form method="POST" action="{{ route('payments.store', $order) }}"
                                      enctype="multipart/form-data" class="mt-3 space-y-4">
                                    @csrf
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-stone-700" for="type">Jenis pembayaran</label>
                                        <select name="type" id="type" class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                                            @if (! $order->dp_paid)
                                                <option value="dp">DP ({{ rp($order->dp_amount) }})</option>
                                            @endif
                                            @if ($order->dp_paid && $sisa > 0)
                                                <option value="pelunasan">Pelunasan ({{ rp($sisa) }})</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-stone-700" for="proof_image">Bukti transfer (JPG/PNG, maks 4 MB)</label>
                                        <input type="file" name="proof_image" id="proof_image" accept="image/*" required
                                               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                                        @error('proof_image')
                                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                        @error('type')
                                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">
                                        Kirim Bukti
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Ringkasan bayar --}}
            <aside>
                <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="font-semibold text-stone-900">Ringkasan Pembayaran</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Total harga</dt>
                            <dd class="font-semibold text-stone-800">{{ rp($order->total_price) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Sudah dibayar</dt>
                            <dd class="font-semibold text-emerald-600">{{ rp($order->total_paid) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-stone-100 pt-3">
                            <dt class="font-medium text-stone-700">Sisa</dt>
                            <dd class="font-bold text-rose-600">{{ rp($sisa) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 rounded-lg bg-stone-50 p-3 text-xs leading-5 text-stone-500">
                        Alur: pesanan dikonfirmasi admin &rarr; bayar DP &rarr; admin verifikasi &rarr; lunasi sisa &rarr; acara selesai.
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
