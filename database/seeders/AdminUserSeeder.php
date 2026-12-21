<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = env('INITIAL_ADMIN_EMAIL', 'admin@riseosolutions.com');
        $adminPassword = env('INITIAL_ADMIN_PASSWORD', 'RiseO#2026Secure!');

        $superAdmin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'RiseO Super Admin',
                'password' => Hash::make($adminPassword),
                'phone' => '+91-97731 24586',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $superAdminRole = Role::where('slug', 'super-admin')->first();
        if ($superAdminRole && ! $superAdmin->roles->contains($superAdminRole->id)) {
            $superAdmin->roles()->attach($superAdminRole->id);
        }
    }
}

