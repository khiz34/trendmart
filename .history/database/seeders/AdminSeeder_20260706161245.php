<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin - Khizar
        $admin = User::create([
            'name'      => 'Khizar',
            'email'     => 'admin@trendmart.com',
            'password'  => bcrypt('password123'),
        ]);
        $admin->roles()->attach(
            Role::where('name', 'super_admin')->first()
        );

        // Vendor 1 - My Bags Brand
        $vendor1 = User::create([
            'name'      => 'Khizar Bags'
            'email'     => 'nags@trendmart.com',
            'password'  => bcrypt('passwrod123'),
        ]);
        $vendor1->roles()->attach(
            Role::where('name', 'vendor')->first()
        );

        // vendor 2 - Twist & Twin
        $vendor2 = User::create([
            'name'      => 'Twist & Twin',
            'email'     => 'twist&twin@trendmart.com',
            'password'  => bcrypt('password123'),
        ]);
        $vendor2->roles()->attach(
            Role::where('name', 'vendor')->first()
        );

        // Customer
        $customer = User::create([
            'name'     => 'Ramis',
            'email'    => 'customer@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $customer->roles()->attach(
            Role::where('name', 'customer')->first()
        );

        // Delivery Boy
        $delivery = User::create([
            'name'     => 'Mahtab',
            'email'    => 'delivery@trendmart.com',
            'password' => bcrypt('password123'),
        ]);
        $delivery->roles()->attach(
            Role::where('name', 'delivery')->first()
        );
    }
}
