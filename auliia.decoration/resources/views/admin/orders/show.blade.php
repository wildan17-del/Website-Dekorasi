@extends('layouts.admin')

@section('title', 'Detail Pesanan '.$order->order_code)

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">&larr; Kembali ke daftar pesanan</a>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <h1 class="font-serif text-2xl font-bold text-stone-900">{{ $order->order_code }}</h1>
        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ status_badge($order->status) }}">{{ status_label($order->status) }}</span>
    </div>

    @if ($order->admin_note)
        <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <strong>Catatan penolakan:</strong> {{ $order->admin_note }}
        </div>
    @endif

    {{-- Aksi --}}
    @if ($order->status === 'menunggu')
        <div class="mt-5 rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-stone-900">Tindakan</h2>
            <p class="mt-1 text-sm text-stone-500">Tanggal <strong>{{ $order->event_date->format('d M Y') }}</strong> akan terkunci setelah pesanan diterima.</p>

            <div class="mt-4 flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.orders.terima', $order) }}">
                    @csrf @method('PATCH')
                    <button class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">Terima Pesanan</button>
                </form>

                <div x-data="{ show: false }" @keydown.escape.window="show = false">
                    <button @click="show = true" class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">Tolak Pesanan</button>
                    <div x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 p-4">
                        <form method="POST" action="{{ route('admin.orders.tolak', $order) }}" @click.outside="show = false"
                              class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                            @csrf @method('PATCH')
                            <h3 class="font-semibold text-stone-900">Tolak Pesanan {{ $order->order_code }}</h3>
                            <p class="mt-1 text-sm text-stone-500">Alasan akan ditampilkan ke pelanggan.</p>
                            <textarea name="admin_note" rows="3" required placeholder="Contoh: jadwal bentrok dengan acara lain"
                                      class="mt-4 w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">{{ old('admin_note') }}</textarea>
                            @error('admin_note')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                            <div class="mt-4 flex gap-2">
                                <button class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">Konfirmasi Tolak</button>
                                <button type="button" @click="show = false" class="rounded-lg border border-stone-300 px-4 py-2 text-sm text-stone-600">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array($order->status, ['dp_dibayar', 'lunas'], true))
        <div class="mt-5 rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-stone-900">Tandai Selesai</h2>
            <p class="mt-1 text-sm text-stone-500">Setelah acara selesai, ubah statusnya agar jadwal tetap bersih.</p>
            <form method="POST" action="{{ route('admin.orders.selesai', $order) }}" class="mt-4"
                  onsubmit="return confirm('Tandai pesanan ini selesai?')">
                @csrf @method('PATCH')
                <button class="rounded-lg bg-stone-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-stone-700">Tandai Selesai</button>
            </form>
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-stone-900">Data Pesanan</h2>
                <dl class="mt-4 divide-y divide-stone-100 text-sm">
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">Pelanggan</dt>
                        <dd class="text-right font-medium text-stone-800">{{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">WhatsApp</dt>
                        <dd class="text-right font-medium text-stone-800">{{ $order->user->phone ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">Model dekorasi</dt>
                        <dd class="text-right font-medium text-stone-800">{{ $order->decoration->name ?? '-' }} ({{ $order->decoration->category->name ?? '-' }})</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">Tanggal acara</dt>
                        <dd class="text-right font-medium text-stone-800">{{ $order->event_date->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">Lokasi</dt>
                        <dd class="max-w-sm text-right font-medium text-stone-800">{{ $order->event_location }}</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">Catatan pelanggan</dt>
                        <dd class="max-w-sm text-right font-medium text-stone-800">{{ $order->notes ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between py-2">
                        <dt class="text-stone-500">Dibuat</dt>
                        <dd class="text-right font-medium text-stone-800">{{ $order->created_at->translatedFormat('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-stone-900">Pembayaran</h2>

                @if ($order->payments->isEmpty())
                    <p class="mt-3 text-sm text-stone-500">Belum ada pembayaran masuk.</p>
                @else
                    <ul class="mt-4 space-y-4">
                        @foreach ($order->payments as $payment)
                            <li class="rounded-lg border border-stone-100 bg-stone-50 p-4">
                                <div class="flex flex-wrap items-start gap-4">
                                    <a href="{{ $payment->proof_url }}" target="_blank">
                                        <img src="{{ $payment->proof_url }}" alt="Bukti pembayaran" class="h-24 w-24 rounded-lg border border-stone-200 object-cover">
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-stone-800">
                                            {{ $payment->type === 'dp' ? 'DP' : 'Pelunasan' }} &middot; {{ rp($payment->amount) }}
                                        </div>
                                        <div class="mt-1 text-xs text-stone-500">
                                            {{ $payment->created_at->translatedFormat('d M Y H:i') }}
                                        </div>
                                        <span class="mt-2 inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold
                                            {{ $payment->status === 'diterima' ? 'bg-emerald-100 text-emerald-700' : ($payment->status === 'ditolak' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                            {{ payment_label($payment->status) }}
                                        </span>
                                    </div>

                                    @if ($payment->status === 'menunggu_verifikasi')
                                        <div class="flex gap-2">
                                            <form method="POST" action="{{ route('admin.payments.verifikasi', $payment) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="action" value="terima">
                                                <button class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500">Terima</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.payments.verifikasi', $payment) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="action" value="tolak">
                                                <button class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-500">Tolak</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <aside>
            <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-stone-900">Ringkasan Dana</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-stone-500">Total harga</dt>
                        <dd class="font-semibold text-stone-800">{{ rp($order->total_price) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-stone-500">DP wajib</dt>
                        <dd class="font-semibold text-stone-800">{{ rp($order->dp_amount) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-stone-500">Sudah diterima</dt>
                        <dd class="font-semibold text-emerald-600">{{ rp($paid) }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-stone-100 pt-3">
                        <dt class="font-medium text-stone-700">Sisa</dt>
                        <dd class="font-bold text-rose-600">{{ rp($sisa) }}</dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>
@endsection
