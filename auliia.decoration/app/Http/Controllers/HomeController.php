<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Decoration;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('decorations')->latest()->get();

        $recommended = Decoration::active()
            ->recommended()
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        $latest = Decoration::active()
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        return view('home', [
            'categories' => $categories,
            'recommended' => $recommended->isEmpty() ? $latest : $recommended,
            'latest' => $latest,
            'totalDecorations' => Decoration::active()->count(),
        ]);
    }
}
