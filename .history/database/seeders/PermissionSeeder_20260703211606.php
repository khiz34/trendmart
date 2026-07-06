<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Super Admin Permissions
            [
                'name'          => 'manage-users',
                'display_name'  => 'Manage Users',
                'description'   => 'Add, edit, delete users'
            ],
            [
                'name'          => 'manage-vendors',
                'display_name'  => 'Manage Vanedors',
                'description'   => 'Approve, ban vendors'
            ],

            // Vendor Permissions
            [
                'name'          => 'manage products',
                'display_name'  => 'Manage Products',
                'description'   => 'Add, edit, delete own products'
            ],

            // Customer Permissions
            [
                'name'          => 'place-order',
                'display-name'  => 'Place Order',
                'description'   => 'Place orders on TrendMart'
            ],
            [
                'name'          => 'write-review',
                'display_name'  => 'Write Review',
                'description'   => 'Can Write product reviews'
            ],

            // Delivery Permissions
            [
                'name'          => 'update-delivery',
                'display_name'  => 'Update Delivery',
                'description'   => 'Update order delivery status'
            ],
        ];
        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}
