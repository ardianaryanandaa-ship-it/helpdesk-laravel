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
        $legacyRoles = [
            'requester' => 'user',
            'agent' => 'technician',
            'admin' => 'super_admin',
        ];
        $unknownRoles = DB::table('users')
            ->whereNotIn('role', array_keys($legacyRoles))
            ->distinct()
            ->pluck('role');

        if ($unknownRoles->isNotEmpty()) {
            throw new RuntimeException('Cannot migrate unknown user roles: '.$unknownRoles->implode(', '));
        }

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->timestamps();
        });

        $timestamp = now();
        DB::table('roles')->insert([
            ['slug' => 'user', 'name' => 'User', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'technician', 'name' => 'Teknisi', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['slug' => 'super_admin', 'name' => 'Super Admin', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles')->restrictOnDelete();
        });

        $roleIds = DB::table('roles')->pluck('id', 'slug');

        foreach ($legacyRoles as $legacyRole => $roleSlug) {
            DB::table('users')
                ->where('role', $legacyRole)
                ->update(['role_id' => $roleIds[$roleSlug]]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->nullable(false)->change();
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('requester')->after('password');
        });

        $legacyRoles = [
            'user' => 'requester',
            'technician' => 'agent',
            'super_admin' => 'admin',
        ];
        $roleIds = DB::table('roles')->pluck('id', 'slug');

        foreach ($legacyRoles as $roleSlug => $legacyRole) {
            DB::table('users')
                ->where('role_id', $roleIds[$roleSlug])
                ->update(['role' => $legacyRole]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->dropConstrainedForeignId('role_id');
        });

        Schema::dropIfExists('roles');
    }
};
