<?php

namespace App\Http\Controllers;

use App\Models\Decoration;
use App\Models\Package;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $popularDecorations = Decoration::where('is_popular', true)
            ->with('vendor')
            ->latest()
            ->take(6)
            ->get();

        $packages = Package::whereIn('tier', ['silver', 'gold', 'premium'])
            ->get()
            ->sortBy(fn ($package) => array_search($package->tier, ['silver', 'gold', 'premium']))
            ->take(3)
            ->values();

        return view('home', [
            'popularDecorations' => $popularDecorations,
            'packages' => $packages,
        ]);
    }
}
