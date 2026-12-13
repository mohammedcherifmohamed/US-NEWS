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
            'manage hotels',
            'deactivate hotels',
            'manage products',
            'deactivate products',
            'manage employees',
            'view deliveries',
            'create deliveries',
            'reschedule deliveries',
            'view reports',
            'create reports',
            'validate reports',
            'manage invoices',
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
            'manage hotels',
            'manage products',
            'manage employees',
            'view deliveries',
            'create deliveries',
            'reschedule deliveries',
            'view reports',
            'validate reports',
            'manage invoices',
        ]);

        $livreurRole = Role::firstOrCreate(['name' => User::ROLE_LIVREUR]);
        $livreurRole->syncPermissions([
            'view deliveries',
            'view reports',
            'create reports',
        ]);
        $password = "password";
        $accounts = [
            [
                'name' => 'admin K.',
                'email' => 'admin@admin.com',
                'phone' => '0550 00 00 01',
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'password' => $password,
            ],
            [
                'name' => 'yassmina B.',
                'email' => 'yasmina@admin.com',
                'phone' => '0550 00 00 02',
                'role' => User::ROLE_COMMERCIALE,
                'status' => User::STATUS_ACTIVE,
                'password' => $password,
            ],
            [
                'name' => 'Ahmed M.',
                'email' => 'ahmed@yasratex.dz',
                'phone' => '0550 00 00 03',
                'role' => User::ROLE_LIVREUR,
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
