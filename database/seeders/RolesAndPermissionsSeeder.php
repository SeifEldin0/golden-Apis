<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [

            'dashboard.view',

            'category.view',
            'category.create',
            'category.update',
            'category.delete',

            'product.view',
            'product.create',
            'product.update',
            'product.delete',

            'customer.view',

            'reservation.view',
            'reservation.update',

            'review.view',
            'review.delete',

            'order.view',
            'order.update',
        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }

        $adminRole =
            Role::firstOrCreate([
                'name' => 'Admin'
            ]);

        $userRole =
            Role::firstOrCreate([
                'name' => 'User'
            ]);

        $adminRole->givePermissionTo(
            Permission::all()
        );
    }
}