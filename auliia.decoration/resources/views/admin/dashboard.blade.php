@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total Pesanan</div>
            <div class="mt-2 text-3xl font-bold text-stone-900">{{ $stats['pesanan'] }}</div>
            <div class="mt-1 text-xs text-stone-400">semua status</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Menunggu Konfirmasi</div>
            <div class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['menunggu'] }}</div>
            <a href="{{ route('admin.orders.index', ['status' => 'menunggu']) }}" class="mt-1 block text-xs font-semibold text-rose-600 hover:underline">Tinjau sekarang &rarr;</a>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pendapatan (diterima)</div>
            <div class="mt-2 text-3xl font-bold text-emerald-600">{{ rp($stats['pendapatan']) }}</div>
            <div class="mt-1 text-xs text-stone-400">DP + pelunasan terverifikasi</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Model Dekorasi</div>
            <div class="mt-2 text-3xl font-bold text-stone-900">{{ $stats['dekorasi'] }}</div>
            <div class="mt-1 text-xs text-stone-400">{{ $blockedCount }} tanggal diblokir</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Pesanan terbaru --}}
        <div class="xl:col-span-2">
            <div class="rounded-xl border border-stone-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
                    <h2 class="font-semibold text-stone-900">Pesanan Terbaru</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                            <tr>
                                <th class="px-5 py-3">Kode</th>
                                <th class="px-5 py-3">Pelanggan</th>
                                <th class="px-5 py-3">Tanggal Acara</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($recentOrders as $order)
                                <tr class="hover:bg-stone-50">
                                    <td class="px-5 py-3">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold text-rose-600 hover:underline">{{ $order->order_code }}</a>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="font-medium text-stone-800">{{ $order->user->name ?? '-' }}</div>
                                        <div class="text-xs text-stone-400">{{ $order->decoration->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-5 py-3 text-stone-600">{{ $order->event_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ status_badge($order->status) }}">{{ status_label($order->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-stone-400">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pembayaran menunggu --}}
            <div class="mt-6 rounded-xl border border-stone-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
                    <h2 class="font-semibold text-stone-900">Bukti Bayar Menunggu Verifikasi</h2>
                    <a href="{{ route('admin.payments.index', ['status' => 'menunggu_verifikasi']) }}" class="text-sm font-semibold text-rose-600 hover:underline">Semua &rarr;</a>
                </div>
                <ul class="divide-y divide-stone-100">
                    @forelse ($pendingPayments as $payment)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <img src="{{ $payment->proof_url }}" alt="" class="h-11 w-11 rounded-md border border-stone-200 object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-stone-800">
                                    {{ $payment->type === 'dp' ? 'DP' : 'Pelunasan' }} {{ rp($payment->amount) }}
                                    &middot; <span class="font-mono text-xs">{{ $payment->order->order_code }}</span>
                                </div>
                                <div class="text-xs text-stone-400">{{ $payment->order->user->name ?? '-' }} &middot; {{ $payment->created_at->diffForHumans() }}</div>
                            </div>
                            <a href="{{ route('admin.payments.index', ['status' => 'menunggu_verifikasi']) }}" class="text-xs font-semibold text-rose-600 hover:underline">Verifikasi</a>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-stone-400">Tidak ada yang menunggu.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Jadwal terdekat --}}
        <div>
            <div class="rounded-xl border border-stone-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
                    <h2 class="font-semibold text-stone-900">Jadwal Terdekat</h2>
                    <a href="{{ route('admin.schedule.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">Kalender &rarr;</a>
                </div>
                <ul class="divide-y divide-stone-100">
                    @forelse ($upcoming as $order)
                        <li class="px-5 py-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-stone-800">{{ $order->event_date->format('d M Y') }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ status_badge($order->status) }}">{{ status_label($order->status) }}</span>
                            </div>
                            <div class="mt-1 text-xs text-stone-500">
                                {{ $order->decoration->name ?? '-' }} &middot; {{ $order->user->name ?? '-' }}
                            </div>
                            <div class="mt-1 font-mono text-[11px] text-rose-600">{{ $order->order_code }}</div>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-stone-400">Belum ada jadwal.</li>
                    @endforelse
                </ul>
            </div>

            <div class="mt-6 rounded-xl bg-rose-700 p-5 text-white">
                <h3 class="font-semibold">Kelola jadwal</h3>
                <p class="mt-2 text-sm text-rose-100">Blokir tanggal libur atau yang sudah penuh supaya tidak menerima pesanan baru.</p>
                <a href="{{ route('admin.schedule.index') }}" class="mt-3 inline-block rounded-lg bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">
                    Buka Kalender
                </a>
            </div>
        </div>
    </div>
@endsection
