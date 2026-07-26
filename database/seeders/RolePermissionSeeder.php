<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [

            'dashboard.view',

            'role.view',
            'role.create',
            'role.edit',
            'role.delete',

            'permission.view',
            'permission.create',
            'permission.edit',
            'permission.delete',

            'user.view',
            'user.create',
            'user.edit',
            'user.delete',

            'category.view',
            'category.create',
            'category.edit',
            'category.delete',

            'product.view',
            'product.create',
            'product.edit',
            'product.delete',

            'order.view',
            'order.edit',
            'order.delete'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'Manager',
            'guard_name' => 'web'
        ]);

        $staff = Role::firstOrCreate([
            'name' => 'Staff',
            'guard_name' => 'web'
        ]);

        $customer = Role::firstOrCreate([
            'name' => 'Customer',
            'guard_name' => 'web'
        ]);

        $admin->syncPermissions(Permission::all());

        $manager->syncPermissions([
            'dashboard.view',
            'category.view',
            'category.create',
            'category.edit',
            'product.view',
            'product.create',
            'product.edit',
            'order.view',
            'order.edit'
        ]);

        $staff->syncPermissions([
            'dashboard.view',
            'order.view'
        ]);

        $adminUser = \App\Models\User::updateOrCreate(
            ['email' => 'rrtukadiya@gmail.com'],
            [
                'name' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $adminUser->syncRoles([$admin]);
    }
}
