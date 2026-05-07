<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage users',
            'manage roles',
            'manage services',
            'manage bookings',
            'manage payments',
            'view dashboard',
            'create bookings',
            'view own bookings',
            'cancel own bookings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and Assign Permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            'create bookings',
            'view own bookings',
            'cancel own bookings',
        ]);

        // Create Admin User
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@bookingsystem.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole($adminRole);

        // Create Test User
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'user@bookingsystem.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_active' => true,
        ]);
        $user->assignRole($userRole);
    }
}
