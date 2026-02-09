<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin Role and give all permissions
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $adminRole->givePermissionTo(Permission::all());

        // Create Editor Role with limited permissions
        $editorRole = Role::create(['name' => 'editor', 'guard_name' => 'api']);
        $editorRole->givePermissionTo(['permissions.view', 'roles.manage']);
    }
}
