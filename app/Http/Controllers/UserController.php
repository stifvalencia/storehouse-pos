<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('permissions')->latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $user->load('permissions');
        $permissions = Permission::ordered()->get()->groupBy('group');
        return view('users.edit', compact('user', 'permissions'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,cajero,empresa,usuario,estudiante',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $data = $request->only('name', 'email');

        // Solo el administrador puede cambiar el rol
        if (auth()->user()->isAdmin()) {
            // No permitir que el admin se quite el rol a sí mismo
            if ($user->id === auth()->id()) {
                $data['role'] = 'admin';
            } else {
                $data['role'] = $request->role;
            }
        }

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $path = $request->file('photo')->store('users', 'public');
            $data['photo'] = $path;
        }

        $user->update($data);

        // Sincronizar permisos individuales del usuario
        if ($user->id !== auth()->id() || !$user->isAdmin()) {
            $permIds = Permission::whereIn('name', $request->input('permissions', []))->pluck('id')->toArray();
            $user->permissions()->sync($permIds);
        } else {
            $user->permissions()->sync([]);
        }

        Cache::forget("user_permissions:{$user->id}");

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        // Evitar que el usuario se elimine a sí mismo
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}