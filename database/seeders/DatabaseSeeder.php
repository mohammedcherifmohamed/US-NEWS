<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'manage clients',
            'deactivate clients',
            'manage employees',
            'view reports',
            'create reports',
            'validate reports',
            'manage users',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $adminRole = Role::firstOrCreate(['name' => User::ROLE_ADMIN]);
        $adminRole->syncPermissions($permissions);

        $commercialeRole = Role::firstOrCreate(['name' => User::ROLE_COMMERCIALE]);
        $commercialeRole->syncPermissions([
            'view dashboard',
            'manage clients',
            'view reports',
            'create reports',
        ]);

        $password = "password";

        $accounts = [
            [
                'name' => 'Yasmine K.',
                'email' => 'admin@yasratex.dz',
                'phone' => '0550 00 00 01',
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'password' => $password,
            ],
            [
                'name' => 'Sara B.',
                'email' => 'sara@yasratex.dz',
                'phone' => '0550 00 00 02',
                'role' => User::ROLE_COMMERCIALE,
                'status' => User::STATUS_ACTIVE,
                'password' => $password,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
            $user->syncRoles([$user->role]);
        }

        $this->call(DemoDataSeeder::class);
    }
}
