<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = Auth::user();

        $bookings = $user->bookings()
            ->with(['vendor', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', [
            'user' => $user,
            'bookings' => $bookings,
            'totalBookings' => $user->bookings()->count(),
            'totalDesigns' => $user->designs()->count(),
            'pendingBookings' => $user->bookings()->where('status', 'pending')->count(),
            'completedBookings' => $user->bookings()->where('status', 'completed')->count(),
        ]);
    }
}
