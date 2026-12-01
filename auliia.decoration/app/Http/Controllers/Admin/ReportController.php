<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));
        $start = Carbon::parse($bulan.'-01')->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $orders = Order::whereBetween('event_date', [$start, $end])
            ->with(['user', 'decoration'])
            ->orderBy('event_date')
            ->get();

        $pendapatan = Payment::where('status', 'diterima')
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');

        $perStatus = Order::whereBetween('event_date', [$start, $end])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $bulanList = collect(range(0, 5))
            ->map(fn ($i) => now()->subMonths(5 - $i)->format('Y-m'));

        $hitung = Order::whereDate('event_date', '>=', now()->subMonths(5)->startOfMonth())
            ->get()
            ->countBy(fn (Order $order) => $order->event_date->format('Y-m'));

        $rekapBulanan = $bulanList->mapWithKeys(
            fn ($key) => [$key => $hitung->get($key, 0)]
        );

        return view('admin.reports.index', [
            'orders' => $orders,
            'pendapatan' => $pendapatan,
            'perStatus' => $perStatus,
            'rekapBulanan' => $rekapBulanan,
            'bulan' => $bulan,
        ]);
    }
}
