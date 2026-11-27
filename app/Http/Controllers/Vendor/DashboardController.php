<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $vendor = Auth::user()->vendor;

        if (! $vendor) {
            abort(403, 'Akun Anda belum memiliki profil vendor.');
        }

        $bookings = $vendor->bookings()
            ->with(['user', 'package'])
            ->latest()
            ->take(8)
            ->get();

        $acceptedRevenue = $vendor->bookings()
            ->whereIn('status', ['accepted', 'completed'])
            ->sum('total_amount');

        return view('vendor.dashboard', [
            'vendor' => $vendor,
            'bookings' => $bookings,
            'totalDecorations' => $vendor->decorations()->count(),
            'totalPackages' => $vendor->packages()->count(),
            'pendingBookings' => $vendor->bookings()->where('status', 'pending')->count(),
            'totalBookings' => $vendor->bookings()->count(),
            'acceptedRevenue' => $acceptedRevenue,
            'unreadConsultations' => $vendor->consultations()->where('status', 'unread')->count(),
        ]);
    }
}
