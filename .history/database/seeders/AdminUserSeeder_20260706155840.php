<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin — Khizar
        $admin = User::create([
            'name'     => 'Khizar',
            'email'    => 'admin@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $admin->roles()->attach(
            Role::where('name', 'super_admin')->first()
        );

        // Vendor 1 — Your Bags Brand
        $vendor1 = User::create([
            'name'     => 'Khizar Bags',
            'email'    => 'bags@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $vendor1->roles()->attach(
            Role::where('name', 'vendor')->first()
        );

        // Vendor 2 — Twist & Twin
        $vendor2 = User::create([
            'name'     => 'Twist and Twin',
            'email'    => 'twisttwin@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $vendor2->roles()->attach(
            Role::where('name', 'vendor')->first()
        );

        // Customer
        $customer = User::create([
            'name'     => 'Ali',
            'email'    => 'customer@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $customer->roles()->attach(
            Role::where('name', 'customer')->first()
        );

        // Delivery Boy
        $delivery = User::create([
            'name'     => 'Kamran',
            'email'    => 'delivery@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $delivery->roles()->attach(
            Role::where('name', 'delivery')->first()
        );
    }
}