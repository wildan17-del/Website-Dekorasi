<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Decoration;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Form pemesanan. */
    public function create(Decoration $decoration): View|RedirectResponse
    {
        abort_unless($decoration->is_active, 404);

        if (! auth()->check()) {
            return redirect()->route('login')->with('status', 'Silakan login dulu untuk memesan.');
        }

        return view('orders.create', [
            'decoration' => $decoration,
        ]);
    }

    /** Simpan pesanan. */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $decoration = Decoration::findOrFail($request->validated('decoration_id'));

        $order = Order::create([
            'order_code' => Order::generateOrderCode(),
            'user_id' => auth()->id(),
            'decoration_id' => $decoration->id,
            'event_date' => $request->validated('event_date'),
            'event_location' => $request->validated('event_location'),
            'notes' => $request->validated('notes'),
            'total_price' => $decoration->price,
            'dp_amount' => $decoration->dp_amount,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pesanan {$order->order_code} dikirim, menunggu konfirmasi admin.");
    }

    /** Riwayat pesanan milik user. */
    public function index(): View
    {
        $orders = auth()->user()->orders()
            ->with('decoration.category')
            ->latest()
            ->paginate(10);

        return view('orders.index', ['orders' => $orders]);
    }

    /** Detail pesanan milik user. */
    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['decoration.category', 'payments' => fn ($q) => $q->latest()]);

        return view('orders.show', [
            'order' => $order,
            'sisa' => $order->sisa,
        ]);
    }

    /** API: cek ketersediaan tanggal. */
    public function cekTanggal(Request $request): JsonResponse
    {
        $request->validate(['date' => 'required|date']);

        $available = Order::isDateAvailable($request->query('date'));

        return response()->json([
            'date' => $request->query('date'),
            'available' => $available,
            'message' => $available
                ? 'Tanggal tersedia.'
                : 'Tanggal sudah terisi atau diblokir, pilih tanggal lain.',
        ]);
    }
}
