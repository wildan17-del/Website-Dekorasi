<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status');

        $bookings = Booking::with(['user', 'vendor', 'package', 'payments'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('booking_code', 'like', '%'.$request->string('search').'%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'vendor.user', 'package', 'design', 'payments', 'review.user']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'accepted', 'rejected', 'completed', 'cancelled'])],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan '.$booking->booking_code.' diperbarui.');
    }
}
