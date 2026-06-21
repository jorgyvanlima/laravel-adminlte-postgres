<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        Permission::create(['name' => 'manage stack']);
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'view dashboard']);
        Permission::create(['name' => 'edit articles']);

        // Create Roles and Assign Permissions
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        $managerRole = Role::create(['name' => 'Manager']);
        $managerRole->givePermissionTo(['view dashboard', 'edit articles']);

        $sellerRole = Role::create(['name' => 'Seller']);
        $sellerRole->givePermissionTo(['view dashboard']);

        // Create Default Users with Roles
        $admin = User::firstOrCreate(
            ['email' => 'admin@lnxzero.dev'],
            [
                'name' => 'LNX Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole($adminRole);

        $manager = User::firstOrCreate(
            ['email' => 'manager@lnxzero.dev'],
            [
                'name' => 'LNX Manager',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $manager->assignRole($managerRole);

        $seller = User::firstOrCreate(
            ['email' => 'seller@lnxzero.dev'],
            [
                'name' => 'LNX Seller',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $seller->assignRole($sellerRole);
    }
}
