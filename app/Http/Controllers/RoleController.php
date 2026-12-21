<?php

namespace App\Http\Controllers;

use App\Support\AccessPermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('access.roles.index', [
            'roles' => Role::withCount('users')->with('permissions')->orderBy('name')->get()
                ->map(function (Role $role) {
                    $role->permission_count = $role->name === config('access.admin_role')
                        ? count(AccessPermissionCatalog::all())
                        : $role->permissions->count();

                    return $role;
                }),
            'adminRole' => config('access.admin_role'),
        ]);
    }

    public function create(): View
    {
        return view('access.roles.form', [
            'role' => null,
            'modules' => config('access.modules'),
            'actions' => config('access.actions'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);
        $this->syncPermissions($role, $validated['permissions'] ?? []);

        return to_route('roles.index')->with('success', 'Role berhasil dibuat.');
    }

    public function edit(Role $role): View
    {
        abort_if($role->name === config('access.admin_role'), 403);

        return view('access.roles.form', [
            'role' => $role->load('permissions'),
            'modules' => config('access.modules'),
            'actions' => config('access.actions'),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->name === config('access.admin_role'), 403);

        $validated = $request->validate($this->rules($role));
        $role->update(['name' => $validated['name']]);
        $this->syncPermissions($role, $validated['permissions'] ?? []);

        return to_route('roles.index')->with('success', 'Role dan permission berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->name === config('access.admin_role'), 403);

        if ($role->users()->exists()) {
            return back()->withErrors([
                'role' => 'Role masih digunakan oleh pengguna. Pindahkan pengguna ke role lain sebelum menghapusnya.',
            ]);
        }

        $role->delete();

        return to_route('roles.index')->with('success', 'Role berhasil dihapus.');
    }

    private function rules(?Role $role = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9][a-z0-9_-]*$/',
                Rule::notIn([config('access.admin_role')]),
                Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role?->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(AccessPermissionCatalog::all())],
        ];
    }

    private function syncPermissions(Role $role, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $role->syncPermissions($permissions);
    }
}
