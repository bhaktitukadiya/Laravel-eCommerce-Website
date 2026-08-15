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
            'order.delete',

            'subscriber.view',
            'subscriber.create',
            'subscriber.edit',
            'subscriber.delete'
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
            ['email' => 'tukadiyabhakti233@gmail.com'],
            [
                'name' => 'admin',
                'phone' => '+1 555-0199',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'status' => true,
                'email_verified_at' => now(),
            ]
        );
        $adminUser->syncRoles([$admin]);

        $managerUser = \App\Models\User::updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Store Manager',
                'phone' => '+1 555-0188',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'status' => true,
                'email_verified_at' => now(),
            ]
        );
        $managerUser->syncRoles([$manager]);

        $staffUser = \App\Models\User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Support Staff',
                'phone' => '+1 555-0177',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'status' => true,
                'email_verified_at' => now(),
            ]
        );
        $staffUser->syncRoles([$staff]);
    }
}
