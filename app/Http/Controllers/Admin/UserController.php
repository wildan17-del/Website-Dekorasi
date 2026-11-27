<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->get('role');

        $users = User::with('vendor')
            ->when($role, fn ($query) => $query->where('role', $role))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['customer', 'vendor', 'admin'])],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak bisa mengubah role akun sendiri.');
        }

        $user->update(['role' => $validated['role']]);

        if ($validated['role'] === 'vendor' && ! $user->vendor) {
            $user->vendor()->create([
                'shop_name' => 'Toko Dekorasi '.$user->name,
                'is_verified' => false,
            ]);
        }

        return back()->with('success', 'Role user diperbarui.');
    }
}
