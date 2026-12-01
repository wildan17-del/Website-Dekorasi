@extends('layouts.admin')

@section('title', 'Laporan Pesanan')

@section('content')
    <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase text-stone-500" for="bulan">Bulan</label>
                <input type="month" id="bulan" name="bulan" value="{{ $bulan }}"
                       class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
            </div>
            <button class="rounded-lg bg-rose-600 px-5 py-2 text-sm font-semibold text-white hover:bg-rose-500">Tampilkan</button>
        </form>
    </div>

    {{-- Ringkasan bulan --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total Pesanan</div>
            <div class="mt-2 text-3xl font-bold text-stone-900">{{ $orders->count() }}</div>
            <div class="mt-1 text-xs text-stone-400">acara {{ \Illuminate\Support\Carbon::parse($bulan.'-01')->translatedFormat('F Y') }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pendapatan Masuk</div>
            <div class="mt-2 text-3xl font-bold text-emerald-600">{{ rp($pendapatan) }}</div>
            <div class="mt-1 text-xs text-stone-400">pembayaran diterima</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Lunas</div>
            <div class="mt-2 text-3xl font-bold text-rose-600">{{ $perStatus->get('lunas', 0) }}</div>
            <div class="mt-1 text-xs text-stone-400">pesanan lunas</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Selesai</div>
            <div class="mt-2 text-3xl font-bold text-stone-700">{{ $perStatus->get('selesai', 0) }}</div>
            <div class="mt-1 text-xs text-stone-400">acara selesai</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
                <div class="border-b border-stone-100 px-5 py-4">
                    <h2 class="font-semibold text-stone-900">Daftar Pesanan Bulan Ini</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                            <tr>
                                <th class="px-5 py-3">Tanggal Acara</th>
                                <th class="px-5 py-3">Kode</th>
                                <th class="px-5 py-3">Pelanggan</th>
                                <th class="px-5 py-3">Model</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-stone-50">
                                    <td class="px-5 py-3 text-stone-600">{{ $order->event_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs font-bold text-rose-600 hover:underline">{{ $order->order_code }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-stone-700">{{ $order->user->name ?? '-' }}</td>
                                    <td class="px-5 py-3 text-stone-600">{{ $order->decoration->name ?? '-' }}</td>
                                    <td class="px-5 py-3 font-semibold text-stone-800">{{ rp($order->total_price) }}</td>
                                    <td class="px-5 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ status_badge($order->status) }}">{{ status_label($order->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-stone-400">Tidak ada pesanan di bulan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-stone-900">Rekap 6 Bulan Terakhir</h2>
                <ul class="mt-4 space-y-3">
                    @forelse ($rekapBulanan as $bulanKey => $total)
                        @php
                            $label = \Illuminate\Support\Carbon::parse($bulanKey.'-01')->translatedFormat('F Y');
                            $max = $rekapBulanan->max() ?: 1;
                            $pct = round($total / $max * 100);
                        @endphp
                        <li>
                            <div class="flex justify-between text-sm">
                                <span class="text-stone-600">{{ $label }}</span>
                                <span class="font-semibold text-stone-800">{{ $total }}</span>
                            </div>
                            <div class="mt-1 h-2 overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full bg-rose-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-stone-400">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-stone-900">Status Bulan Ini</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach (\App\Models\Order::STATUSES as $status)
                        <li class="flex items-center justify-between">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ status_badge($status) }}">{{ status_label($status) }}</span>
                            <span class="font-semibold text-stone-800">{{ $perStatus->get($status, 0) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
@endsection
