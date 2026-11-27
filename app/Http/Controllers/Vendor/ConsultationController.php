<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(): View
    {
        $vendor = Auth::user()->vendor;

        abort_unless($vendor, 403);

        $consultations = $vendor->consultations()
            ->with('user')
            ->latest()
            ->get();

        return view('vendor.consultations.index', compact('consultations'));
    }

    public function markRead(Consultation $consultation): RedirectResponse
    {
        $vendor = Auth::user()->vendor;

        abort_unless($vendor && $consultation->vendor_id === $vendor->id, 403);

        $consultation->update(['status' => 'read']);

        return back()->with('success', 'Konsultasi ditandai sudah dibaca.');
    }

    public function reply(Request $request, Consultation $consultation): RedirectResponse
    {
        $vendor = Auth::user()->vendor;

        abort_unless($vendor && $consultation->vendor_id === $vendor->id, 403);

        $request->validate([
            'reply' => ['required', 'string', 'max:2000'],
        ]);

        $consultation->update(['status' => 'replied']);

        return back()->with('success', 'Balasan konsultasi terkirim ke pelanggan.');
    }
}
