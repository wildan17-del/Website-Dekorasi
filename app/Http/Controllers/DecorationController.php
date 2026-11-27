<?php

namespace App\Http\Controllers;

use App\Models\Decoration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DecorationController extends Controller
{
    public function index(Request $request): View
    {
        $themes = ['minimalis', 'modern', 'tradisional', 'rustic', 'mewah'];
        $categoryLabels = Decoration::categoryLabels();

        $decorations = Decoration::with('vendor')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('theme', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->when($request->filled('theme'), fn ($query) => $query->where('theme', $request->string('theme')))
            ->when($request->filled('min_price'), fn ($query) => $query->where('price', '>=', $request->number('min_price')))
            ->when($request->filled('max_price'), fn ($query) => $query->where('price', '<=', $request->number('max_price')))
            ->orderBy($request->get('sort') === 'price_asc' ? 'price' : ($request->get('sort') === 'price_desc' ? 'price' : 'created_at'),
                in_array($request->get('sort'), ['price_desc'], true) ? 'desc' : ($request->get('sort') === 'price_asc' ? 'asc' : 'desc'))
            ->paginate(9)
            ->withQueryString();

        $hasFilter = $request->filled(['search', 'category', 'theme', 'min_price', 'max_price']);

        return view('decorations.index', compact('decorations', 'themes', 'categoryLabels', 'hasFilter'));
    }

    public function show(Decoration $decoration): View
    {
        $decoration->load('vendor');

        return view('decorations.show', [
            'decoration' => $decoration,
            'relatedDecorations' => Decoration::where('category', $decoration->category)
                ->where('id', '!=', $decoration->id)
                ->with('vendor')
                ->take(3)
                ->get(),
        ]);
    }
}
