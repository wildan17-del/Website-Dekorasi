<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /** Upload bukti DP atau pelunasan. */
    public function store(StorePaymentRequest $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $type = $request->validated('type');

        $allowedStatus = ['dikonfirmasi', 'dp_dibayar'];
        if (! in_array($order->status, $allowedStatus, true)) {
            return back()->with('error', 'Pembayaran hanya bisa dilakukan setelah pesanan dikonfirmasi admin.');
        }

        if ($type === 'dp') {
            if ($order->dp_paid) {
                return back()->with('error', 'DP untuk pesanan ini sudah dibayar.');
            }
            $amount = (float) $order->dp_amount;
        } else {
            if (! $order->dp_paid) {
                return back()->with('error', 'DP belum dibayar, lunasi DP dulu sebelum pelunasan.');
            }
            if ($order->sisa <= 0) {
                return back()->with('error', 'Pesanan ini sudah lunas.');
            }
            $amount = $order->sisa;
        }

        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'order_id' => $order->id,
            'type' => $type,
            'amount' => $amount,
            'proof_image' => $path,
            'status' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim, menunggu verifikasi admin.');
    }

    /** Batalkan pembayaran yang masih menunggu verifikasi. */
    public function destroy(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->order->user_id === $request->user()->id, 403);

        if ($payment->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran yang sudah diverifikasi tidak bisa dibatalkan.');
        }

        Storage::disk('public')->delete($payment->proof_image);
        $payment->delete();

        return back()->with('success', 'Pembayaran dibatalkan.');
    }
}
