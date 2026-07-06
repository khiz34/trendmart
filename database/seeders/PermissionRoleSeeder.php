<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin → sab permissions
        $superAdmin = Role::where('name', 'super_admin')->first();
        $superAdmin->permissions()->attach(
            Permission::whereIn('name', [
                'manage-users',
                'manage-vendors',
                'manage-products',
                'manage-orders',
                'place-order',
                'write-review',
                'update-delivery'
            ])->pluck('id')
        );

        // Vendor → apne products aur orders manage kare
        $vendor = Role::where('name', 'vendor')->first();
        $vendor->permissions()->attach(
            Permission::whereIn('name', [
                'manage-products',
                'manage-orders',
            ])->pluck('id')
        );

        // Customer → order place kare aur review likhe
        $customer = Role::where('name', 'customer')->first();
        $customer->permissions()->attach(
            Permission::whereIn('name', [
                'place-order',
                'write-review',
            ])->pluck('id')
        );

        // Delivery → sirf delivery status update kare
        $delivery = Role::where('name', 'delivery')->first();
        $delivery->permissions()->attach(
            Permission::whereIn('name', [
                'update-delivery',
            ])->pluck('id')
        );
    }
}