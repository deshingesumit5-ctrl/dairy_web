<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionAndRoleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'organizations' => 'Organization Master',
            'centres' => 'Centre Master',
            'users' => 'User Master',
            'roles' => 'Role Master',
            'permissions' => 'Permission Matrix',
            'centre_features' => 'Centre Feature Configuration',
            'audit_logs' => 'Audit Log',
            'milk_collection' => 'Milk Collection',
            'billing' => 'Billing & Payments',
            'reports' => 'Reports',
        ];

        $actions = ['view', 'add', 'edit', 'delete'];

        foreach ($modules as $module => $moduleLabel) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(
                    ['module' => $module, 'action' => $action],
                    ['label' => ucfirst($action) . ' ' . $moduleLabel]
                );
            }
        }

        $allPermissionIds = Permission::pluck('id')->all();

        $mainAdminRole = Role::firstOrCreate(
            ['slug' => 'main_dairy_admin', 'level' => 'main_dairy', 'centre_id' => null],
            ['name' => 'Main Dairy Admin', 'description' => 'Full system access', 'is_default' => true, 'is_active' => true]
        );
        $mainAdminRole->permissions()->syncWithoutDetaching($allPermissionIds);

        $centreAdminRole = Role::firstOrCreate(
            ['slug' => 'centre_admin', 'level' => 'centre', 'centre_id' => null],
            ['name' => 'Centre Admin', 'description' => 'Centre-level administrator', 'is_default' => true, 'is_active' => true]
        );
        $centreAdminPerms = Permission::whereIn('module', ['users', 'roles', 'permissions', 'audit_logs', 'milk_collection', 'billing', 'reports'])
            ->pluck('id')->all();
        $centreAdminRole->permissions()->syncWithoutDetaching($centreAdminPerms);

        $operatorRole = Role::firstOrCreate(
            ['slug' => 'centre_operator', 'level' => 'centre', 'centre_id' => null],
            ['name' => 'Centre Operator', 'description' => 'Daily operations', 'is_default' => true, 'is_active' => true]
        );
        $operatorPerms = Permission::whereIn('module', ['milk_collection', 'billing', 'reports'])
            ->whereIn('action', ['view', 'add', 'edit'])
            ->pluck('id')->all();
        $operatorRole->permissions()->syncWithoutDetaching($operatorPerms);

        $viewerRole = Role::firstOrCreate(
            ['slug' => 'viewer', 'level' => 'centre', 'centre_id' => null],
            ['name' => 'Viewer', 'description' => 'Read-only access', 'is_default' => true, 'is_active' => true]
        );
        $viewerPerms = Permission::where('action', 'view')->pluck('id')->all();
        $viewerRole->permissions()->syncWithoutDetaching($viewerPerms);
    }
}
