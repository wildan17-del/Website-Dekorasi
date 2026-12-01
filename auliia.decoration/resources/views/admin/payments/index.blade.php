@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="grid gap-3 md:grid-cols-4">
            <select name="status" class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="type" class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="">DP &amp; pelunasan</option>
                <option value="dp" @selected(($filters['type'] ?? '') === 'dp')>DP saja</option>
                <option value="pelunasan" @selected(($filters['type'] ?? '') === 'pelunasan')>Pelunasan saja</option>
            </select>
            <button class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">Filter</button>
            <a href="{{ route('admin.payments.index') }}" class="rounded-lg border border-stone-300 px-4 py-2 text-center text-sm text-stone-600 hover:bg-stone-50">Reset</a>
        </form>
    </div>

    @if ($pendingCount > 0)
        <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Ada <strong>{{ $pendingCount }}</strong> bukti pembayaran menunggu verifikasi.
        </div>
    @endif

    <div class="mt-5 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">Bukti</th>
                        <th class="px-5 py-3">Pesanan</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3">Nominal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3">
                                <a href="{{ $payment->proof_url }}" target="_blank">
                                    <img src="{{ $payment->proof_url }}" alt="Bukti" class="h-14 w-14 rounded-md border border-stone-200 object-cover">
                                </a>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.orders.show', $payment->order) }}" class="font-mono font-bold text-rose-600 hover:underline">{{ $payment->order->order_code }}</a>
                                <div class="text-xs text-stone-400">{{ $payment->order->event_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3 text-stone-700">{{ $payment->order->user->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $payment->type === 'dp' ? 'bg-sky-100 text-sky-700' : 'bg-indigo-100 text-indigo-700' }}">
                                    {{ $payment->type === 'dp' ? 'DP' : 'Pelunasan' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 font-semibold text-stone-800">{{ rp($payment->amount) }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                    {{ $payment->status === 'diterima' ? 'bg-emerald-100 text-emerald-700' : ($payment->status === 'ditolak' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                    {{ payment_label($payment->status) }}
                                </span>
                                @if ($payment->paid_at)
                                    <div class="mt-1 text-[11px] text-stone-400">{{ $payment->paid_at->format('d M Y H:i') }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                @if ($payment->status === 'menunggu_verifikasi')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.payments.verifikasi', $payment) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="terima">
                                            <button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500">Terima</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.payments.verifikasi', $payment) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="tolak">
                                            <button class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-500">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-stone-400">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-stone-400">Tidak ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $payments->links() }}
    </div>
@endsection
