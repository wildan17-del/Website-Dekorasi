<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Booking $booking): View
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['vendor', 'package', 'payments']);

        return view('customer.payments.show', compact('booking'));
    }

    public function pay(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_id' => ['required', 'exists:payments,id'],
            'method' => ['required', Rule::in(['transfer', 'ewallet', 'qris'])],
        ]);

        $payment = $booking->payments()->findOrFail($validated['payment_id']);

        if ($payment->status === 'paid') {
            return back()->with('error', 'Pembayaran ini sudah lunas.');
        }

        if ($payment->type === 'final') {
            $downPayment = $booking->payments()->where('type', 'dp')->first();
            if ($downPayment && $downPayment->status !== 'paid') {
                return back()->with('error', 'DP harus dibayar terlebih dahulu sebelum pelunasan.');
            }
        }

        if (! in_array($booking->status, ['accepted', 'completed'], true)) {
            return back()->with('error', 'Pembayaran hanya bisa dilakukan setelah pesanan dikonfirmasi vendor.');
        }

        $payment->update([
            'method' => $validated['method'],
            'status' => 'paid',
            'proof_code' => 'TRX-'.strtoupper(substr(uniqid(), -8)),
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Simulasi pembayaran berhasil! Bukti: '.$payment->proof_code);
    }
}
