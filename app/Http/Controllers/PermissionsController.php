<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class PermissionsController extends Controller
{
    public function index()
    {
        $permissions = Permission::ordered()->get()->groupBy('group');
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        $groups = Permission::distinct('group')->pluck('group')->filter()->sort()->values();
        return view('permissions.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:permissions,name|regex:/^[a-z0-9._-]+$/i',
            'label'       => 'required|string|max:100',
            'group'       => 'required|string|max:50',
            'new_group'   => 'nullable|string|max:50|required_if:group,nuevo',
            'description' => 'nullable|string|max:500',
        ]);

        $group = $request->group === 'nuevo' ? $request->new_group : $request->group;

        Permission::create([
            'name'        => $request->name,
            'label'       => $request->label,
            'group'       => $group,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permiso creado correctamente.');
    }

    public function edit(Permission $permission)
    {
        $groups = Permission::distinct('group')->pluck('group')->filter()->sort()->values();
        return view('permissions.edit', compact('permission', 'groups'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:permissions,name,' . $permission->id . '|regex:/^[a-z0-9._-]+$/i',
            'label'       => 'required|string|max:100',
            'group'       => 'required|string|max:50',
            'new_group'   => 'nullable|string|max:50|required_if:group,nuevo',
            'description' => 'nullable|string|max:500',
        ]);

        $group = $request->group === 'nuevo' ? $request->new_group : $request->group;

        $permission->update([
            'name'        => $request->name,
            'label'       => $request->label,
            'group'       => $group,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permiso actualizado correctamente.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permiso eliminado correctamente.');
    }

    /**
     * Matriz de permisos por usuario (Trabajadores)
     */
    public function matrix()
    {
        $users = User::where('role', '!=', 'admin')->with('permissions')->get();
        $permissions = Permission::ordered()->get()->groupBy('group');
        $allPermissionNames = $permissions->flatten()->pluck('name')->toArray();

        $userPermissions = [];
        foreach ($users as $user) {
            $userPermissions[$user->id] = $user->permissions->pluck('name')->toArray();
        }

        return view('permissions.matrix', compact('users', 'permissions', 'userPermissions', 'allPermissionNames'));
    }

    /**
     * Actualización masiva de la matriz por usuario
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'users' => 'required|array',
            'users.*' => 'array',
        ]);

        foreach ($request->users as $userId => $permissions) {
            $user = User::findOrFail($userId);

            if ($user->isAdmin()) continue;

            $user->permissions()->sync(
                Permission::whereIn('name', $permissions)->pluck('id')->toArray()
            );
        }

        return redirect()->route('admin.permissions.matrix')
            ->with('success', 'Matriz de permisos actualizada correctamente.');
    }
}