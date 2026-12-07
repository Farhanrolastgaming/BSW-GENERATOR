<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Ensure ONLY 2 roles exist: 'admin' and 'user'
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Delete any other unused roles
        Role::whereNotIn('name', ['admin', 'user'])->delete();

        // Find or create the ONLY 1 Admin account
        $admin = User::firstOrCreate(
            ['email' => 'admin@genautopress.com'],
            [
                'name' => 'Admin GenAutoPress',
                'password' => bcrypt('password'),
            ]
        );
        $admin->syncRoles([$adminRole]);

        // Assign 'user' role to all other users in database
        $allUsers = User::where('id', '!=', $admin->id)->get();
        foreach ($allUsers as $u) {
            $u->syncRoles([$userRole]);
        }
    }
}
