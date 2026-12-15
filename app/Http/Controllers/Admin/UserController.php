<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['role', 'opd'])->orderBy('name')->get();
        $roles = Role::orderBy('id')->get();
        $opds = Opd::where('is_active', true)->orderBy('nama_opd')->get();

        return view('admin.users.index', compact('users', 'roles', 'opds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|max:50',
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'opd_id' => 'nullable|exists:opds,id',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:6',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        User::create($validated);
        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|max:50',
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'opd_id' => 'nullable|exists:opds,id',
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:6',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);
        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleRole(Role $role)
    {
        if (!Auth::user()->isSuperadmin()) {
            abort(403, 'Hanya Superadmin yang dapat mengubah status role.');
        }

        if ($role->slug === 'superadmin') {
            return back()->withErrors(['role' => 'Role Superadmin tidak dapat dinonaktifkan.']);
        }

        $role->is_active = !$role->is_active;
        $role->save();

        $status = $role->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Role {$role->name} berhasil {$status}.");
    }
}
