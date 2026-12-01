<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDecorationRequest;
use App\Models\Category;
use App\Models\Decoration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DecorationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Decoration::with('category')->latest();

        if ($request->filled('q')) {
            $keyword = $request->query('q');
            $query->where('name', 'like', "%{$keyword}%");
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->query('kategori'));
        }

        return view('admin.decorations.index', [
            'decorations' => $query->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.decorations.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreDecorationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('decorations', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_recommended'] = $request->boolean('is_recommended');
        $data['is_active'] = $request->boolean('is_active');

        Decoration::create($data);

        return redirect()->route('admin.decorations.index')->with('success', 'Model dekorasi ditambahkan.');
    }

    public function edit(Decoration $decoration): View
    {
        return view('admin.decorations.edit', [
            'decoration' => $decoration,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(StoreDecorationRequest $request, Decoration $decoration): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($decoration->image);
            $data['image'] = $request->file('image')->store('decorations', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_recommended'] = $request->boolean('is_recommended');
        $data['is_active'] = $request->boolean('is_active');

        $decoration->update($data);

        return redirect()->route('admin.decorations.index')->with('success', 'Model dekorasi diperbarui.');
    }

    public function destroy(Decoration $decoration): RedirectResponse
    {
        if ($decoration->orders()->exists()) {
            return back()->with('error', 'Dekorasi punya riwayat pesanan, nonaktifkan saja.');
        }

        Storage::disk('public')->delete($decoration->image);
        $decoration->delete();

        return back()->with('success', 'Model dekorasi dihapus.');
    }
}
