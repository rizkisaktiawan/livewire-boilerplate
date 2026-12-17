<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions grouped by modules
        $permissions = [
            // Users Module
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',

            // Departments Module
            'view-departments',
            'create-departments',
            'edit-departments',
            'delete-departments',

            // Business Units Module
            'view-business-units',
            'create-business-units',
            'edit-business-units',
            'delete-business-units',

            // Roles Module
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',

            // Activity Logs Module
            'view-activity-logs',

            // Reporting
            'export-reports',

            // Application Settings
            'manage-settings',

            // File Manager
            'manage-files',

            // Queue Monitor
            'manage-queue',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create Admin role and assign all permissions
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web'], [
            'description' => 'Full system administrator access',
        ]);
        $adminRole->givePermissionTo(Permission::all());
    }
}
