<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('roles')->where('is_admin', true)->latest();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleId = $request->integer('role_id')) {
            $query->whereHas('roles', fn ($rq) => $rq->where('roles.id', $roleId));
        }

        $admins = $query->paginate(20)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('admins', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'is_admin' => true,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $user->roles()->sync([$validated['role_id']]);

        return back()->with('success', 'Admin user created.');
    }

    public function updateRole(Request $request, User $adminUser): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $adminUser->update(['is_active' => $request->boolean('is_active', true)]);
        $adminUser->roles()->sync([$validated['role_id']]);

        return back()->with('success', 'Admin permissions updated.');
    }

    public function destroy(User $adminUser): RedirectResponse
    {
        if ($adminUser->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $adminUser->delete();

        return back()->with('success', 'Admin user removed.');
    }
}
