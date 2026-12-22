<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Permission::DEFINITIONS as $slug => $definition) {
            Permission::updateOrCreate(
                ['slug' => $slug],
                ['name' => $definition['name'], 'menu' => $definition['menu']]
            );
        }
    }
}
