<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'decoration'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('q')) {
            $keyword = $request->query('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('order_code', 'like', "%{$keyword}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('bulan')) {
            $query->whereDate('event_date', '>=', $request->query('bulan').'-01')
                ->whereDate('event_date', '<=', Carbon::parse($request->query('bulan').'-01')->endOfMonth());
        }

        $statuses = array_combine(Order::STATUSES, array_map('status_label', Order::STATUSES));

        return view('admin.orders.index', [
            'orders' => $query->paginate(10)->withQueryString(),
            'statuses' => $statuses,
            'filters' => $request->only(['status', 'q', 'bulan']),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'decoration.category', 'payments' => fn ($q) => $q->latest()]);

        $paid = $order->total_paid;

        return view('admin.orders.show', [
            'order' => $order,
            'paid' => $paid,
            'sisa' => max(0, (float) $order->total_price - $paid),
        ]);
    }

    public function terima(Order $order): RedirectResponse
    {
        if ($order->status !== 'menunggu') {
            return back()->with('error', 'Hanya pesanan berstatus menunggu yang bisa diterima.');
        }

        if (! Order::isDateAvailable($order->event_date->format('Y-m-d'), $order->id)) {
            return back()->with('error', 'Tanggal sudah dipakai pesanan lain atau diblokir.');
        }

        $order->update(['status' => 'dikonfirmasi', 'admin_note' => null]);

        return back()->with('success', 'Pesanan dikonfirmasi, tanggal terkunci.');
    }

    public function tolak(Request $request, Order $order): RedirectResponse
    {
        if ($order->status !== 'menunggu') {
            return back()->with('error', 'Hanya pesanan berstatus menunggu yang bisa ditolak.');
        }

        $data = $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        $order->update(['status' => 'batal', 'admin_note' => $data['admin_note']]);

        return back()->with('success', 'Pesanan ditolak.');
    }

    public function selesai(Order $order): RedirectResponse
    {
        if (! in_array($order->status, ['dp_dibayar', 'lunas'], true)) {
            return back()->with('error', 'Pesanan belum bisa ditandai selesai.');
        }

        $order->update(['status' => 'selesai']);

        return back()->with('success', 'Pesanan ditandai selesai.');
    }
}
