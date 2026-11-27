<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('vendor.profile', [
            'vendor' => Auth::user()->vendor,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $vendor = Auth::user()->vendor;

        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'city' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $vendor->update($validated);

        return back()->with('success', 'Profil bisnis berhasil diperbarui.');
    }
}
