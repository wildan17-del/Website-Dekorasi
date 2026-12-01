<x-app-layout>
    <x-slot name="title">Pesanan Saya - {{ config('app.name') }}</x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-serif text-3xl font-bold text-stone-900">Pesanan Saya</h1>
                <p class="mt-2 text-sm text-stone-500">Riwayat pemesanan dan status pembayarannya.</p>
            </div>
            <a href="{{ route('decorations.index') }}" class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">
                Pesan Lagi
            </a>
        </div>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-xl border border-dashed border-stone-300 bg-white p-14 text-center">
                <p class="font-semibold text-stone-700">Belum ada pesanan</p>
                <p class="mt-1 text-sm text-stone-500">Mulai dari katalog, pilih dekorasi favorit Anda.</p>
                <a href="{{ route('decorations.index') }}" class="mt-4 inline-block rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">
                    Lihat Katalog
                </a>
            </div>
        @else
            <div class="mt-8 space-y-4">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}"
                       class="flex flex-col gap-4 rounded-xl border border-stone-200 bg-white p-5 shadow-sm transition hover:border-rose-300 hover:shadow-md sm:flex-row sm:items-center">
                        <div class="relative h-24 w-full shrink-0 overflow-hidden rounded-lg bg-stone-100 sm:h-20 sm:w-28">
                            @if ($order->decoration?->image)
                                <img src="{{ asset('storage/'.$order->decoration->image) }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-sm font-bold text-stone-800">{{ $order->order_code }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ status_badge($order->status) }}">
                                    {{ status_label($order->status) }}
                                </span>
                            </div>
                            <div class="mt-1 truncate font-medium text-stone-900">{{ $order->decoration->name ?? 'Dekorasi dihapus' }}</div>
                            <div class="mt-1 text-sm text-stone-500">
                                Acara: <strong>{{ $order->event_date->format('d M Y') }}</strong>
                                &middot; {{ $order->event_location }}
                            </div>
                        </div>

                        <div class="text-left sm:text-right">
                            <div class="font-bold text-rose-600">{{ rp($order->total_price) }}</div>
                            <div class="text-xs text-stone-400">Dibayar {{ rp($order->total_paid) }}</div>
                            <div class="mt-1 text-xs font-semibold text-stone-600">Detail &rarr;</div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
