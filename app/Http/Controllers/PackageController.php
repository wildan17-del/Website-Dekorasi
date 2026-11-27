<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::with('vendor')
            ->get()
            ->sortBy(fn ($package) => array_search($package->tier, ['silver', 'gold', 'premium']))
            ->groupBy(fn ($package) => $package->tier)
            ->map(fn ($group) => $group->sortBy('price')->values());

        return view('packages.index', ['packages' => $packages]);
    }
}
