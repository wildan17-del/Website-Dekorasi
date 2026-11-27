<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status');

        $vendors = Vendor::with('user')
            ->when($status === 'verified', fn ($q) => $q->where('is_verified', true))
            ->when($status === 'pending', fn ($q) => $q->where('is_verified', false))
            ->when($request->filled('search'), fn ($q) => $q->where('shop_name', 'like', '%'.$request->string('search').'%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.vendors.index', compact('vendors', 'status'));
    }

    public function toggleVerify(Vendor $vendor): RedirectResponse
    {
        $vendor->update(['is_verified' => ! $vendor->is_verified]);

        $label = $vendor->is_verified ? 'diverifikasi' : 'di-unverifikasi';

        return back()->with('success', $vendor->shop_name.' '.$label.'.');
    }
}
