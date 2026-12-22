<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RoleMigrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_migration_maps_legacy_user_roles_to_role_records(): void
    {
        $migration = require database_path('migrations/2026_12_19_201058_migrate_user_roles_to_roles_table.php');
        $migration->down();

        $timestamp = now();
        foreach (['requester', 'agent', 'admin'] as $index => $legacyRole) {
            DB::table('users')->insert([
                'name' => 'Legacy User '.$index,
                'email' => 'legacy-user-'.$index.'@example.test',
                'password' => 'hashed-password',
                'role' => $legacyRole,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }

        $migration->up();

        $rolesByEmail = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->pluck('roles.slug', 'users.email');

        $this->assertSame('user', $rolesByEmail['legacy-user-0@example.test']);
        $this->assertSame('technician', $rolesByEmail['legacy-user-1@example.test']);
        $this->assertSame('super_admin', $rolesByEmail['legacy-user-2@example.test']);
    }
}
