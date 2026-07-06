<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Super Admin Permissions
            [
                'name'         => 'manage-users',
                'display_name' => 'Manage Users',
                'description'  => 'Add, edit, delete users'
            ],
            [
                'name'         => 'manage-vendors',
                'display_name' => 'Manage Vendors',
                'description'  => 'Approve, ban vendors'
            ],

            // Vendor Permissions
            [
                'name'         => 'manage-products',
                'display_name' => 'Manage Products',
                'description'  => 'Add, edit, delete own products'
            ],
            [
                'name'         => 'manage-orders',
                'display_name' => 'Manage Orders',
                'description'  => 'View and manage own orders'
            ],

            // Customer Permissions
            [
                'name'         => 'place-order',
                'display_name' => 'Place Order',
                'description'  => 'Place orders on TrendMart'
            ],
            [
                'name'         => 'write-review',
                'display_name' => 'Write Review',
                'description'  => 'Write product reviews'
            ],

            // Delivery Permissions
            [
                'name'         => 'update-delivery',
                'display_name' => 'Update Delivery',
                'description'  => 'Update order delivery status'
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}