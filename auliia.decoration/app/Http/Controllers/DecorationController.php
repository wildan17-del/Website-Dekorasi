<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Decoration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DecorationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Decoration::active()->with('category');

        $categories = Category::latest()->get();
        $selectedCategory = $request->query('kategori');

        if ($selectedCategory) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $selectedCategory));
        }

        if ($request->filled('q')) {
            $keyword = $request->query('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('harga_min')) {
            $query->where('price', '>=', (float) $request->query('harga_min'));
        }

        if ($request->filled('harga_max')) {
            $query->where('price', '<=', (float) $request->query('harga_max'));
        }

        match ($request->query('urut')) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            'terbaru' => $query->latest(),
            default => $query->orderByDesc('is_recommended')->latest(),
        };

        return view('decorations.index', [
            'decorations' => $query->paginate(9)->withQueryString(),
            'categories' => $categories,
            'filters' => $request->only(['kategori', 'q', 'harga_min', 'harga_max', 'urut']),
        ]);
    }

    public function show(Decoration $decoration): View
    {
        abort_unless($decoration->is_active, 404);

        $related = Decoration::active()
            ->whereKeyNot($decoration->id)
            ->where('category_id', $decoration->category_id)
            ->with('category')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('decorations.show', [
            'decoration' => $decoration->load('category'),
            'related' => $related,
        ]);
    }
}
