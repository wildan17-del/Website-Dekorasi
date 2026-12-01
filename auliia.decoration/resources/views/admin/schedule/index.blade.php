@extends('layouts.admin')

@section('title', 'Jadwal & Blokir Tanggal')

@section('content')
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
                <div class="border-b border-stone-100 px-5 py-4">
                    <h2 class="font-semibold text-stone-900">Kalender Acara</h2>
                    <div class="mt-2 flex flex-wrap gap-4 text-xs text-stone-500">
                        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-sky-600"></span> Dikonfirmasi</span>
                        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-indigo-600"></span> DP dibayar</span>
                        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-emerald-600"></span> Lunas</span>
                        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-rose-500"></span> Diblokir</span>
                    </div>
                </div>
                <div id="kalender" class="p-4"></div>
            </div>

            <div class="mt-6 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
                <div class="border-b border-stone-100 px-5 py-4">
                    <h2 class="font-semibold text-stone-900">Jadwal Mendatang</h2>
                </div>
                <ul class="divide-y divide-stone-100">
                    @forelse ($upcoming as $order)
                        <li class="flex flex-wrap items-center gap-3 px-5 py-3">
                            <div class="w-24 shrink-0 text-sm font-semibold text-stone-800">{{ $order->event_date->format('d M Y') }}</div>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs font-bold text-rose-600 hover:underline">{{ $order->order_code }}</a>
                                <div class="text-sm text-stone-600">{{ $order->decoration->name ?? '-' }} &middot; {{ $order->user->name ?? '-' }}</div>
                                <div class="text-xs text-stone-400">{{ $order->event_location }}</div>
                            </div>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ status_badge($order->status) }}">{{ status_label($order->status) }}</span>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-stone-400">Belum ada jadwal mendatang.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Blokir --}}
        <aside>
            <div class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-stone-900">Blokir Tanggal</h2>
                <p class="mt-1 text-sm text-stone-500">Untuk libur atau tanggal yang sudah penuh.</p>

                <form method="POST" action="{{ route('admin.schedule.blokir') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="mb-1 block text-sm font-medium text-stone-700" for="date">Tanggal</label>
                        <input type="date" name="date" id="date" required min="{{ now()->format('Y-m-d') }}"
                               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                        @error('date') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-stone-700" for="reason">Alasan</label>
                        <input type="text" name="reason" id="reason" required maxlength="100" placeholder="Libur / sudah penuh"
                               value="{{ old('reason', 'libur') }}"
                               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                        @error('reason') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">
                        Blokir Tanggal
                    </button>
                </form>
            </div>

            <div class="mt-6 rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-stone-900">Tanggal Diblokir</h2>
                <ul class="mt-3 divide-y divide-stone-100">
                    @forelse ($blocked as $item)
                        <li class="flex items-center justify-between py-2.5 text-sm">
                            <div>
                                <div class="font-medium text-stone-800">{{ $item->date->format('d M Y') }}</div>
                                <div class="text-xs text-stone-400">{{ $item->reason }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.schedule.unblokir', $item) }}"
                                  onsubmit="return confirm('Buka blokir tanggal ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-rose-600 hover:underline">Buka</button>
                            </form>
                        </li>
                    @empty
                        <li class="py-4 text-center text-sm text-stone-400">Belum ada tanggal diblokir.</li>
                    @endforelse
                </ul>
            </div>
        </aside>
    </div>
@endsection

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const events = @json($events);
        const blocked = @json($blockedEvents);

        new FullCalendar.Calendar(document.getElementById('kalender'), {
            initialView: 'dayGridMonth',
            locale: 'id',
            height: 'auto',
            events: events.concat(blocked),
            dayMaxEvents: 3,
        }).render();
    });
</script>
@endpush
