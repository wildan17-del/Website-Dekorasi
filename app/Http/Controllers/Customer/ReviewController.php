<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Booking $booking): View|RedirectResponse
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'completed') {
            return redirect()->route('customer.bookings.show', $booking)
                ->with('error', 'Ulasan hanya bisa diberikan setelah pesanan selesai.');
        }

        if ($booking->review) {
            return redirect()->route('customer.bookings.show', $booking)
                ->with('error', 'Anda sudah memberi ulasan untuk pesanan ini.');
        }

        return view('customer.reviews.create', [
            'booking' => $booking->load(['vendor', 'package']),
        ]);
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($booking->status !== 'completed' || $booking->review) {
            return redirect()->route('customer.bookings.show', $booking)
                ->with('error', 'Ulasan tidak dapat diberikan untuk pesanan ini.');
        }

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'vendor_id' => $booking->vendor_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        $this->recalculateVendorRating($booking->vendor_id);

        return redirect()->route('customer.bookings.show', $booking)
            ->with('success', 'Terima kasih atas ulasan Anda!');
    }

    private function recalculateVendorRating(int $vendorId): void
    {
        $vendor = Vendor::findOrFail($vendorId);
        $stats = Review::where('vendor_id', $vendorId)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
            ->first();

        $vendor->update([
            'rating' => round($stats->avg_rating ?? 0, 2),
            'total_reviews' => (int) ($stats->total ?? 0),
        ]);
    }
}
