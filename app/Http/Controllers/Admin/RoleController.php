<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Role::query()
            ->withCount('permissions')
            ->withCount('users')
            ->when($request->input('q'), fn ($query, $term) => $query->where('name', 'like', "%{$term}%"))
            ->orderBy('name')
            ->paginate(10)
            ->appends($request->except(['partial', 'page']));

        if ($request->boolean('partial')) {
            return view('admin.roles.table', compact('roles'));
        }

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('admin.roles.form', [
            'role' => null,
            'modules' => RolePermissionSeeder::MODULES,
            'actions' => RolePermissionSeeder::ACTIONS,
            'extras' => ['dashboard.view' => 'Lihat dashboard', 'setting.update' => 'Ubah pengaturan', 'activity.view' => 'Lihat log aktivitas'],
            'assigned' => [],
        ]);
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', [
            'role' => $role,
            'modules' => RolePermissionSeeder::MODULES,
            'actions' => RolePermissionSeeder::ACTIONS,
            'extras' => ['dashboard.view' => 'Lihat dashboard', 'setting.update' => 'Ubah pengaturan', 'activity.view' => 'Lihat log aktivitas'],
            'assigned' => $role->permissions->pluck('name')->all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'permissions' => 'array',
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($this->permissionsFor($role, $request));

        return response()->json(['message' => 'Role berhasil ditambahkan.']);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => 'array',
        ]);

        if ($role->name !== 'Super Admin') {
            $role->update(['name' => $data['name']]);
        }

        $role->syncPermissions($this->permissionsFor($role, $request));

        return response()->json(['message' => 'Role berhasil diperbarui.']);
    }

    public function destroy(Role $role): JsonResponse
    {
        if ($role->name === 'Super Admin') {
            return response()->json(['message' => 'Role Super Admin tidak dapat dihapus.'], 422);
        }

        $role->delete();

        return response()->json(['message' => 'Role berhasil dihapus.']);
    }

    private function permissionsFor(Role $role, Request $request): array
    {
        if ($role->name === 'Super Admin') {
            return Permission::pluck('name')->all();
        }

        $selected = $request->input('permissions', []);

        return Permission::whereIn('name', $selected)->pluck('name')->all();
    }
}
