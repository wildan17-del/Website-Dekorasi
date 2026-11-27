<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $packages = Package::with('vendor')
            ->when($request->filled('tier'), fn ($q) => $q->where('tier', $request->string('tier')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $packages->setCollection(
            $packages->getCollection()->sortBy(fn ($package) => array_search($package->tier, ['silver', 'gold', 'premium']))->values()
        );

        return view('admin.packages.index', compact('packages'));
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->bookings()->exists()) {
            return back()->with('error', 'Paket punya riwayat pesanan, tidak bisa dihapus.');
        }

        $package->delete();

        return back()->with('success', 'Paket dihapus.');
    }
}
