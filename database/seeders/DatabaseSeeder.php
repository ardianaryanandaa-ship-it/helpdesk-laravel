<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        User::updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => Hash::make('password'),
            'role_id' => Role::query()->where('slug', Role::USER)->firstOrFail()->id,
        ]);

        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Helpdesk Admin',
            'password' => Hash::make('password'),
            'role_id' => Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail()->id,
        ]);

        User::updateOrCreate([
            'email' => 'teknisi@example.com',
        ], [
            'name' => 'Teknisi Helpdesk',
            'password' => Hash::make('password'),
            'role_id' => Role::query()->where('slug', Role::TECHNICIAN)->firstOrFail()->id,
        ]);
    }
}
