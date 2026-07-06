<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'         => 'super_admin_khizar',
                'display_name' => 'Super Administrator',
                'description'  => 'Manages everything in TrendMart'
            ],
            [
                'name'         => 'vendor',
                'display_name' => 'Vendor',
                'description'  => 'Sells products on TrendMart'
            ],
            [
                'name'         => 'customer',
                'display_name' => 'Customer',
                'description'  => 'Browses and buys products'
            ],
            [
                'name'         => 'delivery',
                'display_name' => 'Delivery Boy',
                'description'  => 'Delivers orders to customers'
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}