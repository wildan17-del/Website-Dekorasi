<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    private function vendor()
    {
        $vendor = Auth::user()->vendor;

        abort_unless($vendor, 403);

        return $vendor;
    }

    public function index(Request $request): View
    {
        $status = $request->get('status');

        $bookings = $this->vendor()->bookings()
            ->with(['user', 'package', 'design', 'payments'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('vendor.bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
        ]);
    }

    public function show(Booking $booking): View
    {
        abort_unless($booking->vendor_id === $this->vendor()->id, 403);

        $booking->load(['user', 'package', 'design', 'payments', 'review']);

        return view('vendor.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->vendor_id === $this->vendor()->id, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'accepted', 'rejected', 'completed', 'cancelled'])],
        ]);

        $nextStatus = $validated['status'];

        $allowed = [
            'pending' => ['accepted', 'rejected'],
            'accepted' => ['completed', 'cancelled'],
            'rejected' => [],
            'completed' => [],
            'cancelled' => [],
        ];

        if (! in_array($nextStatus, $allowed[$booking->status] ?? [], true)) {
            return back()->with('error', 'Transisi status dari "'.$booking->status.'" ke "'.$nextStatus.'" tidak diizinkan.');
        }

        $booking->update(['status' => $nextStatus]);

        $label = match ($nextStatus) {
            'accepted' => 'diterima',
            'rejected' => 'ditolak',
            'completed' => 'selesai dikerjakan',
            'cancelled' => 'dibatalkan',
            default => $nextStatus,
        };

        return back()->with('success', 'Status pesanan '.$booking->booking_code.' '.$label.'.');
    }
}
