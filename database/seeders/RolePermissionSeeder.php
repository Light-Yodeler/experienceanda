<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ---- Create Permissions ----
        $permissions = [
            // User management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            // Role management
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',
            // Permission management
            'view-permissions',
            'create-permissions',
            'delete-permissions',
            // Dashboard
            'view-admin-dashboard',
            // Guest management
            'view-guests',
            'create-guests',
            'edit-guests',
            'delete-guests',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ---- Create Roles & assign permissions ----

        // Admin: all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // User: can manage guests, but not delete them or manage roles/users
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $userRole->syncPermissions([
            'view-guests',
            'create-guests',
            'edit-guests',
        ]);

        $this->command->info('Roles and permissions seeded successfully.');
    }
}
