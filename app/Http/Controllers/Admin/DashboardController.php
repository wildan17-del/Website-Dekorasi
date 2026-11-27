<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Decoration;
use App\Models\Package;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $rangeDays = (int) $request->get('range', 30);
        $since = now()->subDays($rangeDays);

        $revenuePerDay = Booking::whereIn('status', ['accepted', 'completed'])
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $recentBookings = Booking::with(['user', 'vendor', 'package'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => User::where('role', 'customer')->count(),
            'totalVendors' => Vendor::count(),
            'verifiedVendors' => Vendor::where('is_verified', true)->count(),
            'pendingVendors' => Vendor::where('is_verified', false)->count(),
            'totalDecorations' => Decoration::count(),
            'totalPackages' => Package::count(),
            'totalBookings' => Booking::count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'completedBookings' => Booking::where('status', 'completed')->count(),
            'totalRevenue' => Booking::whereIn('status', ['accepted', 'completed'])->sum('total_amount'),
            'paidRevenue' => Booking::whereIn('status', ['accepted', 'completed'])
                ->whereHas('payments', fn ($q) => $q->where('status', 'paid'))
                ->sum('total_amount'),
            'revenuePerDay' => $revenuePerDay,
            'recentBookings' => $recentBookings,
            'unreadConsultations' => Consultation::where('status', 'unread')->count(),
            'rangeDays' => $rangeDays,
        ]);
    }
}
