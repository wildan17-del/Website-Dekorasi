<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Decoration;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DecorationController extends Controller
{
    public function index(Request $request): View
    {
        $decorations = Decoration::with('vendor')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('theme'), fn ($q) => $q->where('theme', $request->string('theme')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $themes = ['minimalis', 'modern', 'tradisional', 'rustic', 'mewah'];
        $categoryLabels = Decoration::categoryLabels();

        return view('admin.decorations.index', compact('decorations', 'themes', 'categoryLabels'));
    }

    public function create(): View
    {
        return view('admin.decorations.create', [
            'vendors' => Vendor::orderBy('shop_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_id' => ['required', 'exists:vendors,id'],
            'name' => ['required', 'string', 'max:255'],
            'theme' => ['required', 'string', 'in:minimalis,modern,tradisional,rustic,mewah'],
            'category' => ['nullable', 'string', 'in:'.implode(',', Decoration::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $imagePath = $this->storeUploadedImage($request->file('image'));

        Decoration::create([
            'vendor_id' => $validated['vendor_id'],
            'name' => $validated['name'],
            'theme' => $validated['theme'],
            'category' => $validated['category'] ?? 'pernikahan',
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.decorations.index')
            ->with('success', 'Dekorasi berhasil ditambahkan.');
    }

    public function edit(Decoration $decoration): View
    {
        return view('admin.decorations.edit', [
            'decoration' => $decoration,
            'vendors' => Vendor::orderBy('shop_name')->get(),
        ]);
    }

    public function update(Request $request, Decoration $decoration): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_id' => ['required', 'exists:vendors,id'],
            'name' => ['required', 'string', 'max:255'],
            'theme' => ['required', 'string', 'in:minimalis,modern,tradisional,rustic,mewah'],
            'category' => ['nullable', 'string', 'in:'.implode(',', Decoration::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $imagePath = $decoration->image;

        if ($request->hasFile('image')) {
            $newPath = $this->storeUploadedImage($request->file('image'));
            $this->deleteUploadedImage($decoration->image);
            $imagePath = $newPath;
        }

        if ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($decoration->image);
            $imagePath = null;
        }

        $decoration->update([
            'vendor_id' => $validated['vendor_id'],
            'name' => $validated['name'],
            'theme' => $validated['theme'],
            'category' => $validated['category'] ?? 'pernikahan',
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.decorations.index')
            ->with('success', 'Dekorasi berhasil diperbarui.');
    }

    public function togglePopular(Decoration $decoration): RedirectResponse
    {
        $decoration->update(['is_popular' => ! $decoration->is_popular]);

        return back()->with('success', 'Status populer "'.$decoration->name.'" diperbarui.');
    }

    public function destroy(Decoration $decoration): RedirectResponse
    {
        $this->deleteUploadedImage($decoration->image);
        $decoration->delete();

        return back()->with('success', 'Dekorasi dihapus.');
    }
}
