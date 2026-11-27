<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorPageController extends Controller
{
    public function show(Vendor $vendor): View
    {
        $vendor->load(['decorations', 'packages', 'user']);

        $reviews = $vendor->reviews()
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('vendor.show', [
            'vendor' => $vendor,
            'reviews' => $reviews,
        ]);
    }

    public function consult(Request $request, Vendor $vendor): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Consultation::create([
            'user_id' => $request->user()->id,
            'vendor_id' => $vendor->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread',
        ]);

        return back()->with('success', 'Konsultasi berhasil dikirim ke '.$vendor->shop_name.'!');
    }
}
