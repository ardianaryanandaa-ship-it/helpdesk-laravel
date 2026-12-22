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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->primary(['permission_id', 'role_id']);
        });

        $timestamp = now();
        $permissions = [
            ['slug' => 'manage-helpdesk', 'name' => 'Kelola data helpdesk'],
            ['slug' => 'tickets.view-any', 'name' => 'Lihat semua tiket'],
            ['slug' => 'tickets.view-assigned', 'name' => 'Lihat tiket yang ditugaskan'],
            ['slug' => 'tickets.view-own', 'name' => 'Lihat tiket sendiri'],
            ['slug' => 'tickets.create', 'name' => 'Buat tiket'],
            ['slug' => 'tickets.update-any', 'name' => 'Ubah semua tiket'],
            ['slug' => 'tickets.update-assigned', 'name' => 'Ubah tiket yang ditugaskan'],
            ['slug' => 'tickets.delete-any', 'name' => 'Hapus tiket'],
            ['slug' => 'tickets.assign', 'name' => 'Tugaskan teknisi'],
            ['slug' => 'tickets.comment', 'name' => 'Beri komentar'],
            ['slug' => 'tickets.comment-internal', 'name' => 'Buat dan lihat catatan internal'],
            ['slug' => 'tickets.attach', 'name' => 'Unggah lampiran tiket'],
        ];

        DB::table('permissions')->insert(array_map(
            fn (array $permission): array => [...$permission, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            $permissions
        ));

        $roleIds = DB::table('roles')->pluck('id', 'slug');
        $permissionIds = DB::table('permissions')->pluck('id', 'slug');
        $grants = [
            'super_admin' => [
                'manage-helpdesk',
                'tickets.view-any',
                'tickets.create',
                'tickets.update-any',
                'tickets.delete-any',
                'tickets.assign',
                'tickets.comment',
                'tickets.comment-internal',
                'tickets.attach',
            ],
            'technician' => [
                'tickets.view-assigned',
                'tickets.view-own',
                'tickets.create',
                'tickets.update-assigned',
                'tickets.comment',
                'tickets.comment-internal',
                'tickets.attach',
            ],
            'user' => [
                'tickets.view-own',
                'tickets.create',
                'tickets.comment',
                'tickets.attach',
            ],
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
    }
};
