<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,          // Seed roles first
            PermissionSeeder::class,    // Seed permissions next
            AdminSeeder::class,
            PermissionRoleSeeder::class,
        ]);
    }
}