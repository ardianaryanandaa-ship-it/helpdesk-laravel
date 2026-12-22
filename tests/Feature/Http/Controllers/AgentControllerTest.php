<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AgentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_management_route_is_denied_when_the_database_permission_is_removed(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $permission = Permission::query()->where('slug', Permission::USERS_MANAGE)->firstOrFail();
        $superAdmin->role->permissions()->detach($permission);

        $this->actingAs($superAdmin)->get(route('agents.index'))->assertForbidden();
    }

    public function test_super_admin_assigns_a_database_role_when_creating_an_account(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $technicianRole = Role::query()->where('slug', Role::TECHNICIAN)->firstOrFail();

        $response = $this->actingAs($superAdmin)->post(route('agents.store'), [
            'name' => 'New Technician',
            'email' => 'new-technician@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $technicianRole->id,
            'is_active' => true,
        ]);

        $createdUser = User::query()->where('email', 'new-technician@example.test')->firstOrFail();

        $response->assertRedirect();
        $this->assertModelExists($createdUser);
        $this->assertSame($technicianRole->id, $createdUser->role_id);
        $this->assertSame(Role::TECHNICIAN, $createdUser->role->slug);
    }

    public function test_account_creation_rejects_a_role_id_not_in_the_roles_table(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)->from(route('agents.index'))->post(route('agents.store'), [
            'name' => 'Invalid Role User',
            'email' => 'invalid-role@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => 999999,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('agents.index'))
            ->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'invalid-role@example.test']);
    }
}
