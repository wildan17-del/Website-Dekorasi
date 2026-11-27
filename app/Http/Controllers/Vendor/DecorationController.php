<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Decoration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DecorationController extends Controller
{
    private function vendor()
    {
        $vendor = Auth::user()->vendor;

        abort_unless($vendor, 403);

        return $vendor;
    }

    public function index(): View
    {
        return view('vendor.decorations.index', [
            'decorations' => $this->vendor()->decorations()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('vendor.decorations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'theme' => ['required', 'string', 'in:minimalis,modern,tradisional,rustic,mewah'],
            'category' => ['nullable', 'string', 'in:'.implode(',', Decoration::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $this->vendor()->decorations()->create([
            'name' => $validated['name'],
            'theme' => $validated['theme'],
            'category' => $validated['category'] ?? 'pernikahan',
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $this->storeUploadedImage($request->file('image')),
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('vendor.decorations.index')
            ->with('success', 'Dekorasi berhasil ditambahkan.');
    }

    public function edit(Decoration $decoration): View
    {
        abort_unless($decoration->vendor_id === $this->vendor()->id, 403);

        return view('vendor.decorations.edit', compact('decoration'));
    }

    public function update(Request $request, Decoration $decoration): RedirectResponse
    {
        abort_unless($decoration->vendor_id === $this->vendor()->id, 403);

        $validated = $request->validate([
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
            'name' => $validated['name'],
            'theme' => $validated['theme'],
            'category' => $validated['category'] ?? 'pernikahan',
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('vendor.decorations.index')
            ->with('success', 'Dekorasi berhasil diperbarui.');
    }

    public function destroy(Decoration $decoration): RedirectResponse
    {
        abort_unless($decoration->vendor_id === $this->vendor()->id, 403);

        $this->deleteUploadedImage($decoration->image);
        $decoration->delete();

        return redirect()->route('vendor.decorations.index')
            ->with('success', 'Dekorasi dihapus.');
    }
}
