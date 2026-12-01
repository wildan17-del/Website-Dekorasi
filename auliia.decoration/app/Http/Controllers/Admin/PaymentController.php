<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['order.user', 'order.decoration'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->query('type'));
        }

        $statuses = array_combine(Payment::STATUSES, array_map('payment_label', Payment::STATUSES));

        return view('admin.payments.index', [
            'payments' => $query->paginate(10)->withQueryString(),
            'statuses' => $statuses,
            'filters' => $request->only(['status', 'type']),
            'pendingCount' => Payment::where('status', 'menunggu_verifikasi')->count(),
        ]);
    }

    public function verifikasi(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $data = $request->validate([
            'action' => 'required|in:terima,tolak',
        ]);

        $accepted = $data['action'] === 'terima';

        $payment->update([
            'status' => $accepted ? 'diterima' : 'ditolak',
            'paid_at' => $accepted ? now() : null,
        ]);

        if ($accepted) {
            $order = $payment->order;

            if ($payment->type === 'dp') {
                $order->update(['status' => 'dp_dibayar']);
            } elseif ($order->total_paid >= (float) $order->total_price) {
                $order->update(['status' => 'lunas']);
            }

            return back()->with('success', 'Pembayaran diterima.');
        }

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
