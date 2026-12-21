<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RbacFoundationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test role and permission assignment.
     */
    public function test_roles_and_permissions_can_be_assigned(): void
    {
        $role = Role::firstOrCreate(['slug' => 'test-role'], [
            'name' => 'Test Role',
            'is_system' => false,
        ]);

        $permission = Permission::firstOrCreate(['slug' => 'test-permission'], [
            'name' => 'Test Permission',
            'module' => 'testing',
        ]);

        $role->permissions()->syncWithoutDetaching([$permission->id]);

        $user = User::firstOrCreate(['email' => 'rbac-user@riseosolutions.com'], [
            'name' => 'RBAC User',
            'password' => Hash::make('password123'),
            'status' => 'active',
        ]);

        $user->roles()->syncWithoutDetaching([$role->id]);

        $this->assertTrue($user->hasRole('test-role'));
        $this->assertTrue($user->hasPermission('test-permission'));
    }

    /**
     * Test setting helper get and set methods.
     */
    public function test_settings_helper_read_and_write(): void
    {
        Setting::set('test_platform_key', 'RiseOValue2026', 'string', 'testing', true);

        $value = Setting::get('test_platform_key');
        $this->assertEquals('RiseOValue2026', $value);

        // Test fallback
        $fallback = Setting::get('non_existent_key_xyz', 'default_fallback');
        $this->assertEquals('default_fallback', $fallback);
    }
}
