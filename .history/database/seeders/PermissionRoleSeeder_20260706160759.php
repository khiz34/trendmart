<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
      
        // Super Admin Role -> all permissions
        $superAdminROle = Role::where('name', 'super_admin')->first();
        $superAdminROle->permissions()->attach(
            Permission::whereIn('name', [
                'manage_users',
                'mamage_vendors',
                'manage_products',
                'manage_orders',
                'place_order',
                'wrtite_review',
                'update_deliery_status',
            ])->pluck('id')
        );
        
        // vendor Role -> manage products, manage orders
        $vendorRole = Role::where('name', 'vendor')->first();
        $vendorRole->permissions()->attach(
            Permission::whereIn('name', [
                'manage_products',
                'manage_orders',
            ])->pluck('id')
        );

        // customer Role -> place order, write review
        $customerRole = Role::where('name', 'customer')->first();
        $customerRole->permissions()->attach(
            Permission::whereIn('name', [
                'place_order',
                'write_review',
            ])->pluck('id')
        );

        // delivery Role -> update delivery status
        $deliveryRole = Role::where('name', 'delivery')->first();
        $deliveryRole->permissions()->attach(
            Permission::whereIn('name', [
                'update_delivery_status',
            ])->pluck('id')
        );
    }
}