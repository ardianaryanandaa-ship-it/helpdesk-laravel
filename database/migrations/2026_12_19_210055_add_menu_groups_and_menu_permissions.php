<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table): void {
            $table->string('menu')->default('Tiket');
        });

        $menus = [
            'dashboard.view' => 'Dashboard',
            'profile.manage' => 'Profil',
            'manage-helpdesk' => 'Hak Akses',
            'categories.manage' => 'Master Data',
            'users.manage' => 'Master Data',
            'reports.view' => 'Laporan',
            'permissions.manage' => 'Hak Akses',
        ];

        foreach ($menus as $slug => $menu) {
            DB::table('permissions')->where('slug', $slug)->update(['menu' => $menu]);
        }

        $newPermissions = [
            ['slug' => 'dashboard.view', 'name' => 'Akses dashboard', 'menu' => 'Dashboard'],
            ['slug' => 'profile.manage', 'name' => 'Akses dan ubah profil sendiri', 'menu' => 'Profil'],
            ['slug' => 'categories.manage', 'name' => 'Kelola kategori masalah', 'menu' => 'Master Data'],
            ['slug' => 'users.manage', 'name' => 'Kelola pengguna dan teknisi', 'menu' => 'Master Data'],
            ['slug' => 'reports.view', 'name' => 'Lihat laporan', 'menu' => 'Laporan'],
            ['slug' => 'permissions.manage', 'name' => 'Kelola hak akses role', 'menu' => 'Hak Akses'],
        ];
        $timestamp = now();

        DB::table('permissions')->insert(array_map(
            fn (array $permission): array => [...$permission, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            $newPermissions
        ));

        $roleIds = DB::table('roles')->pluck('id', 'slug');
        $permissionIds = DB::table('permissions')->pluck('id', 'slug');
        $grants = [
            'super_admin' => [
                'dashboard.view',
                'profile.manage',
                'categories.manage',
                'users.manage',
                'reports.view',
                'permissions.manage',
            ],
            'technician' => ['dashboard.view', 'profile.manage'],
            'user' => ['dashboard.view', 'profile.manage'],
        ];
        $assignments = [];

        foreach ($grants as $roleSlug => $permissionSlugs) {
            foreach ($permissionSlugs as $permissionSlug) {
                $assignments[] = [
                    'permission_id' => $permissionIds[$permissionSlug],
                    'role_id' => $roleIds[$roleSlug],
                ];
            }
        }

        DB::table('permission_role')->insert($assignments);

        $legacyPermissionId = DB::table('permissions')->where('slug', 'manage-helpdesk')->value('id');

        if ($legacyPermissionId !== null) {
            DB::table('permission_role')->where('permission_id', $legacyPermissionId)->delete();
            DB::table('permissions')->where('id', $legacyPermissionId)->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permissionSlugs = [
            'dashboard.view',
            'profile.manage',
            'categories.manage',
            'users.manage',
            'reports.view',
            'permissions.manage',
        ];
        DB::table('permissions')->whereIn('slug', $permissionSlugs)->delete();

        Schema::table('permissions', function (Blueprint $table): void {
            $table->dropColumn('menu');
        });

        $timestamp = now();
        DB::table('permissions')->insert([
            'slug' => 'manage-helpdesk',
            'name' => 'Kelola data helpdesk',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $roleId = DB::table('roles')->where('slug', 'super_admin')->value('id');
        $permissionId = DB::table('permissions')->where('slug', 'manage-helpdesk')->value('id');
        DB::table('permission_role')->insert([
            'role_id' => $roleId,
            'permission_id' => $permissionId,
        ]);
    }
};
