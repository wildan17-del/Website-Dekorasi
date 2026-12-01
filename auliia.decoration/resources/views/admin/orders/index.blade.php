@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
    <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid gap-3 md:grid-cols-4">
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari kode / nama pelanggan"
                   class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
            <select name="status" class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="month" name="bulan" value="{{ $filters['bulan'] ?? '' }}"
                   class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
            <div class="flex gap-2">
                <button class="flex-1 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-stone-300 px-4 py-2 text-sm text-stone-600 hover:bg-stone-50">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-5 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Model</th>
                        <th class="px-5 py-3">Tanggal Acara</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3 font-mono font-bold text-rose-600">{{ $order->order_code }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-stone-800">{{ $order->user->name ?? '-' }}</div>
                                <div class="text-xs text-stone-400">{{ $order->user->phone ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3 text-stone-600">{{ $order->decoration->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-stone-600">{{ $order->event_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 font-semibold text-stone-800">{{ rp($order->total_price) }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ status_badge($order->status) }}">{{ status_label($order->status) }}</span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-semibold text-stone-700 hover:bg-stone-100">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-stone-400">Tidak ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $orders->links() }}
    </div>
@endsection
