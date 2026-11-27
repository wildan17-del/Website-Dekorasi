<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Design;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesignController extends Controller
{
    public function index(): View
    {
        $designs = Auth::user()->designs()
            ->with('vendor')
            ->latest()
            ->get();

        return view('customer.designs.index', compact('designs'));
    }

    public function create(): View
    {
        return view('customer.designs.create', [
            'vendors' => Vendor::where('is_verified', true)->orderBy('shop_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'theme' => ['required', 'string', Rule::in(['minimalis', 'modern', 'tradisional', 'rustic', 'mewah'])],
            'color' => ['required', 'string', 'max:60'],
            'flowers' => ['required', 'string', 'max:100'],
            'ornaments' => ['required', 'string', 'max:100'],
            'pelaminan' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $design = Auth::user()->designs()->create($validated);

        return redirect()->route('customer.designs.show', $design)
            ->with('success', 'Desain berhasil disimpan!');
    }

    public function show(Design $design): View
    {
        if ($design->user_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.designs.show', [
            'design' => $design,
            'vendors' => Vendor::where('is_verified', true)->orderBy('shop_name')->get(),
        ]);
    }

    public function destroy(Design $design): RedirectResponse
    {
        if ($design->user_id !== Auth::id()) {
            abort(403);
        }

        $design->delete();

        return redirect()->route('customer.designs.index')
            ->with('success', 'Desain dihapus.');
    }

    public function send(Request $request, Design $design): RedirectResponse
    {
        if ($design->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'vendor_id' => ['required', 'exists:vendors,id'],
        ]);

        $design->update([
            'vendor_id' => $validated['vendor_id'],
            'status' => 'sent',
        ]);

        return redirect()->route('customer.designs.show', $design)
            ->with('success', 'Desain dikirim ke vendor untuk konsultasi!');
    }
}
