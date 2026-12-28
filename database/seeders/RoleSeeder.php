<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'create-visitation',
            'view-visitation'
        ];

        $visitationsPermissions = [];

        foreach ($permissions as $permission) {
            $visitationsPermissions[] = Permission::findOrCreate(
                $permission,
                'web'
            );
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findOrCreate('Administrator', 'web')
            ->givePermissionTo($visitationsPermissions);

        Role::findOrCreate('Worker', 'web')
            ->givePermissionTo($visitationsPermissions);
    }
}