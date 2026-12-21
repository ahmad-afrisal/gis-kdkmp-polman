<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_id', 'model_type']);
        });

        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['permission_id', 'model_id', 'model_type']);
        });

        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['permission_id', 'role_id']);
        });

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
    }

    public function test_admin_can_create_a_role_with_custom_permissions_and_assign_it_to_a_user(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        $this->actingAs($admin);

        $this->get(route('roles.index'))->assertOk();

        $this->post(route('roles.store'), [
            'name' => 'editor',
            'permissions' => ['cooperations.view', 'cooperations.create'],
        ])->assertRedirect(route('roles.index'));

        $role = Role::findByName('editor');
        $this->get(route('roles.edit', $role))->assertOk();
        $this->assertTrue($role->hasPermissionTo('cooperations.view'));
        $this->assertTrue($role->hasPermissionTo('cooperations.create'));
        $this->assertNotContains('cooperations.delete', $role->permissions->pluck('name')->all());

        $this->post(route('users.store'), [
            'name' => 'Editor User',
            'email' => 'editor@example.test',
            'password' => 'secure-password-123',
            'password_confirmation' => 'secure-password-123',
            'role_id' => $role->id,
        ])->assertRedirect(route('users.index'));

        $user = User::where('email', 'editor@example.test')->firstOrFail();
        $this->get(route('users.index'))->assertOk();
        $this->get(route('users.edit', $user))->assertOk();
        $this->assertTrue($user->hasRole('editor'));
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_non_admin_cannot_manage_roles_and_admin_role_cannot_be_modified(): void
    {
        $user = $this->createUser('user@example.test');
        $this->actingAs($user)->get(route('roles.index'))->assertForbidden();

        $adminRole = Role::findByName('admin');
        $admin = $this->createUser('admin@example.test', 'admin');

        $this->actingAs($admin)
            ->get(route('roles.edit', $adminRole))
            ->assertForbidden();
    }

    public function test_module_permission_blocks_direct_access_without_the_permission(): void
    {
        $role = Role::create(['name' => 'limited-user', 'guard_name' => 'web']);
        $user = $this->createUser('limited@example.test');
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    private function createUser(string $email, ?string $role = null): User
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => 'secure-password-123',
        ]);

        if ($role) {
            $user->assignRole($role);
        }

        return $user;
    }
}
