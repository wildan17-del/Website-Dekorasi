<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    private function vendor()
    {
        $vendor = Auth::user()->vendor;

        abort_unless($vendor, 403);

        return $vendor;
    }

    public function index(): View
    {
        return view('vendor.packages.index', [
            'packages' => $this->vendor()->packages()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('vendor.packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', Rule::in(['silver', 'gold', 'premium'])],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:3000'],
            'facilities' => ['required', 'array', 'min:1'],
            'facilities.*' => ['string', 'max:255'],
        ]);

        $this->vendor()->packages()->create($validated);

        return redirect()->route('vendor.packages.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        abort_unless($package->vendor_id === $this->vendor()->id, 403);

        return view('vendor.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        abort_unless($package->vendor_id === $this->vendor()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', Rule::in(['silver', 'gold', 'premium'])],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:3000'],
            'facilities' => ['required', 'array', 'min:1'],
            'facilities.*' => ['string', 'max:255'],
        ]);

        $package->update($validated);

        return redirect()->route('vendor.packages.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        abort_unless($package->vendor_id === $this->vendor()->id, 403);

        $package->delete();

        return redirect()->route('vendor.packages.index')
            ->with('success', 'Paket dihapus.');
    }
}
