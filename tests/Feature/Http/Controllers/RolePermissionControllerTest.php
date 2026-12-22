<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RolePermissionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_super_admin_can_view_permission_matrix_from_navigation(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)->get(route('permissions.index'));

        $response->assertOk()
            ->assertSee('Pengaturan Hak Akses')
            ->assertSee(route('permissions.index'), false)
            ->assertSee(route('permissions.update'), false)
            ->assertSee('Super Admin')
            ->assertSee('Teknisi')
            ->assertSee('User');
    }

    public function test_user_cannot_view_permission_matrix_or_see_its_navigation_link(): void
    {
        $user = User::factory()->user()->create();

        $this->actingAs($user)->get(route('permissions.index'))->assertForbidden();
        $this->get(route('dashboard'))->assertOk()->assertDontSee(route('permissions.index'));
    }

    public function test_super_admin_can_update_role_grants_and_cannot_revoke_own_management_access(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $userRole = Role::query()->where('slug', Role::USER)->firstOrFail();
        $technicianRole = Role::query()->where('slug', Role::TECHNICIAN)->firstOrFail();
        $ticketCreation = Permission::query()->where('slug', Permission::TICKETS_CREATE)->firstOrFail();
        $categoryManagement = Permission::query()->where('slug', Permission::CATEGORIES_MANAGE)->firstOrFail();
        $permissionManagement = Permission::query()->where('slug', Permission::PERMISSIONS_MANAGE)->firstOrFail();
        $technician = User::factory()->technician()->create();

        $this->actingAs($technician)->get(route('categories.index'))->assertForbidden();

        $response = $this->actingAs($superAdmin)->put(route('permissions.update'), [
            'permissions' => [
                $categoryManagement->id => [$technicianRole->id],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('permission_role', [
            'permission_id' => $categoryManagement->id,
            'role_id' => $technicianRole->id,
        ]);
        $this->assertDatabaseMissing('permission_role', [
            'permission_id' => $ticketCreation->id,
            'role_id' => $userRole->id,
        ]);
        $this->assertDatabaseHas('permission_role', [
            'permission_id' => $permissionManagement->id,
            'role_id' => $superAdmin->role_id,
        ]);

        $this->actingAs($technician->fresh())
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee(route('categories.index'), false);
    }

    public function test_permission_matrix_rejects_unknown_permission_keys_without_changing_grants(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $userRole = Role::query()->where('slug', Role::USER)->firstOrFail();
        $ticketCreation = Permission::query()->where('slug', Permission::TICKETS_CREATE)->firstOrFail();

        $response = $this->actingAs($superAdmin)->from(route('permissions.index'))->put(route('permissions.update'), [
            'permissions' => [
                999999 => [$userRole->id],
            ],
        ]);

        $response->assertRedirect(route('permissions.index'))
            ->assertSessionHasErrors('permissions');
        $this->assertDatabaseHas('permission_role', [
            'permission_id' => $ticketCreation->id,
            'role_id' => $userRole->id,
        ]);
    }

    public function test_permission_management_cannot_be_granted_to_another_role(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $userRole = Role::query()->where('slug', Role::USER)->firstOrFail();
        $permissionManagement = Permission::query()->where('slug', Permission::PERMISSIONS_MANAGE)->firstOrFail();

        $response = $this->actingAs($superAdmin)->from(route('permissions.index'))->put(route('permissions.update'), [
            'permissions' => [
                $permissionManagement->id => [$userRole->id],
            ],
        ]);

        $response->assertRedirect(route('permissions.index'))
            ->assertSessionHasErrors('permissions');
        $this->assertDatabaseMissing('permission_role', [
            'permission_id' => $permissionManagement->id,
            'role_id' => $userRole->id,
        ]);
        $this->assertDatabaseHas('permission_role', [
            'permission_id' => $permissionManagement->id,
            'role_id' => $superAdmin->role_id,
        ]);
    }
}
