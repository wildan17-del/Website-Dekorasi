<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedDate;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /** Kalender jadwal: acara + tanggal blokir. */
    public function index(): View
    {
        $events = Order::whereIn('status', Order::LOCKING_STATUSES)
            ->with('decoration')
            ->get()
            ->map(fn (Order $order) => [
                'title' => $order->order_code.' - '.($order->decoration->name ?? ''),
                'start' => $order->event_date->format('Y-m-d'),
                'color' => match ($order->status) {
                    'dikonfirmasi' => '#0284c7',
                    'dp_dibayar' => '#4f46e5',
                    'lunas' => '#059669',
                    default => '#78716c',
                },
            ])->values();

        $blocked = BlockedDate::orderBy('date')->get();

        $blockedEvents = $blocked->map(fn (BlockedDate $item) => [
            'title' => 'BLOKIR: '.$item->reason,
            'start' => $item->date->format('Y-m-d'),
            'color' => '#f43f5e',
            'allDay' => true,
        ])->values();

        $upcoming = Order::whereIn('status', Order::LOCKING_STATUSES)
            ->with(['user', 'decoration'])
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->get();

        return view('admin.schedule.index', [
            'events' => $events,
            'blocked' => $blocked,
            'blockedEvents' => $blockedEvents,
            'upcoming' => $upcoming,
        ]);
    }

    public function blokir(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => 'required|date',
            'reason' => 'required|string|max:100',
        ]);

        if (Order::whereIn('status', Order::LOCKING_STATUSES)
            ->whereDate('event_date', $data['date'])->exists()) {
            return back()->with('error', 'Tanggal itu sudah ada acara terkonfirmasi.');
        }

        BlockedDate::updateOrCreate(['date' => $data['date']], ['reason' => $data['reason']]);

        return back()->with('success', "Tanggal {$data['date']} diblokir.");
    }

    public function unblokir(BlockedDate $blockedDate): RedirectResponse
    {
        $blockedDate->delete();

        return back()->with('success', 'Blokir tanggal dibuka.');
    }
}
