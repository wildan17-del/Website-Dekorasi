<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Auth::user()->bookings()
            ->with(['vendor', 'package', 'payments', 'review'])
            ->latest()
            ->get();

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $package = Package::with('vendor')->find($request->integer('package'));

        if (! $package) {
            return redirect()->route('packages.index')
                ->with('error', 'Paket tidak ditemukan.');
        }

        if ($package->vendor->is_verified === false) {
            return redirect()->route('packages.index')
                ->with('error', 'Vendor belum terverifikasi.');
        }

        return view('customer.bookings.create', [
            'package' => $package,
            'designs' => Auth::user()->designs()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'design_id' => ['nullable', 'exists:designs,id', Rule::exists('designs', 'id')->where('user_id', Auth::id())],
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'wedding_date' => ['required', 'date', 'after:today'],
            'address' => ['required', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $package = Package::with('vendor')->findOrFail($validated['package_id']);

        $booking = DB::transaction(function () use ($validated, $package) {
            $total = (float) $package->price;
            $dp = round($total * 0.5);

            $booking = Booking::create([
                'booking_code' => 'AD-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -6)),
                'user_id' => Auth::id(),
                'vendor_id' => $package->vendor_id,
                'package_id' => $package->id,
                'design_id' => $validated['design_id'] ?? null,
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'] ?? Auth::user()->phone,
                'wedding_date' => $validated['wedding_date'],
                'address' => $validated['address'],
                'location' => $validated['location'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $total,
                'dp_amount' => $dp,
                'remaining_amount' => $total - $dp,
                'status' => 'pending',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'type' => 'dp',
                'amount' => $dp,
                'status' => 'unpaid',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'type' => 'final',
                'amount' => $total - $dp,
                'status' => 'unpaid',
            ]);

            return $booking;
        });

        return redirect()->route('customer.payments.show', $booking)
            ->with('success', 'Pesanan '.$booking->booking_code.' berhasil dibuat! Silakan bayar DP.');
    }

    public function show(Booking $booking): View
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['vendor', 'package', 'design', 'payments', 'review']);

        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (! in_array($booking->status, ['pending', 'rejected'], true)) {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan pada status ini.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}
