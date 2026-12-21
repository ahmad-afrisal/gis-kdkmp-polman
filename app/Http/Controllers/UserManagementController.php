<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('access.users.index', [
            'users' => User::with('roles')->orderBy('name')->paginate(20),
            'adminRole' => config('access.admin_role'),
        ]);
    }

    public function create(): View
    {
        return view('access.users.form', [
            'user' => null,
            'roles' => $this->assignableRoles(),
            'isAdmin' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role_id' => $this->assignableRoleRule(),
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->assignRole(Role::findOrFail($validated['role_id']));

        return to_route('users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('access.users.form', [
            'user' => $user->load('roles'),
            'roles' => $this->assignableRoles(),
            'isAdmin' => $user->hasRole(config('access.admin_role')),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role_id' => $this->assignableRoleRule(! $user->hasRole(config('access.admin_role'))),
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        if (!$user->hasRole(config('access.admin_role'))) {
            $user->syncRoles(Role::findOrFail($validated['role_id']));
        }

        return to_route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user()) || $user->hasRole(config('access.admin_role'))) {
            return back()->withErrors([
                'user' => 'Akun admin dan akun yang sedang digunakan tidak dapat dihapus.',
            ]);
        }

        $user->delete();

        return to_route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function assignableRoles()
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->where('name', '!=', config('access.admin_role'))
            ->orderBy('name')
            ->get();
    }

    private function assignableRoleRule(bool $required = true): array
    {
        return array_filter([
            $required ? 'required' : 'nullable',
            Rule::exists('roles', 'id')->where(function ($query) {
                $query->where('guard_name', 'web')
                    ->where('name', '!=', config('access.admin_role'));
            }),
        ]);
    }
}
