<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // Show all roles
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('role-permission.roles.index', compact('roles'));
    }

    // Show create form
    public function create()
    {
        $permissions = Permission::all();
        return view('role-permission.roles.create', compact('permissions'));
    }

    // Store new role
     public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        // Create role
        $role = Role::create([
            'name' => $request->role_name
        ]);

        // Sync permissions using IDs
        $permissions = $request->permissions ?? [];
        $role->syncPermissions(Permission::whereIn('id', $permissions)->get());

        return redirect()->route('roles.index')
            ->with('status', 'Role created successfully');
    }

    // Show edit form
      public function edit(Role $role)
    {
        // Eager load permissions
        $role->load('permissions');

        $permissions = Permission::all();

        // Get IDs of assigned permissions
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('role-permission.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }
    // Update role
   public function update(Request $request, Role $role)
    {
        $request->validate([
            'role_name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
        ]);

        // Update role name
        $role->update([
            'name' => $request->role_name
        ]);

        // Sync permissions using IDs, clear old if none selected
        $permissions = $request->permissions ?? [];
        $role->syncPermissions(Permission::whereIn('id', $permissions)->get());

        return redirect()->route('roles.index')
            ->with('status', 'Role updated successfully');
    }

    // Delete role
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('roles.index')
            ->with('status', 'Role deleted successfully');
    }
}
