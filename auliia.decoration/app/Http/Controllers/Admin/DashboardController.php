<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedDate;
use App\Models\Decoration;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'pesanan' => Order::count(),
            'menunggu' => Order::where('status', 'menunggu')->count(),
            'pendapatan' => Payment::where('status', 'diterima')->sum('amount'),
            'dekorasi' => Decoration::count(),
        ];

        $recentOrders = Order::with(['user', 'decoration'])
            ->latest()
            ->take(6)
            ->get();

        $upcoming = Order::whereIn('status', Order::LOCKING_STATUSES)
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->take(6)
            ->get();

        $pendingPayments = Payment::where('status', 'menunggu_verifikasi')
            ->with('order.user')
            ->latest()
            ->take(5)
            ->get();

        $blockedCount = BlockedDate::whereDate('date', '>=', $today)->count();

        return view('admin.dashboard', compact(
            'stats', 'recentOrders', 'upcoming', 'pendingPayments', 'blockedCount'
        ));
    }
}
