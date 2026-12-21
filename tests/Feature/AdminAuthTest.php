<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated users cannot access admin dashboard.
     */
    public function test_unauthenticated_user_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    /**
     * Admin login page renders successfully.
     */
    public function test_admin_login_page_renders(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('Sign in to Admin');
    }

    /**
     * Valid admin can sign in and view dashboard.
     */
    public function test_valid_admin_can_sign_in(): void
    {
        $role = Role::firstOrCreate(['slug' => 'super-admin'], [
            'name' => 'Super Administrator',
            'is_system' => true,
        ]);

        $admin = User::firstOrCreate(['email' => 'test-admin@riseosolutions.com'], [
            'name' => 'Test Admin',
            'password' => Hash::make('secret-password-123'),
            'status' => 'active',
        ]);

        if (! $admin->roles->contains($role->id)) {
            $admin->roles()->attach($role->id);
        }

        $response = $this->post('/admin/login', [
            'email' => 'test-admin@riseosolutions.com',
            'password' => 'secret-password-123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);

        // Access dashboard
        $dashResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('Dashboard Overview');
    }

    /**
     * Invalid credentials fail authentication.
     */
    public function test_invalid_login_credentials_fail(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'wrong@riseosolutions.com',
            'password' => 'invalid-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Logged-in admin can safely sign out.
     */
    public function test_admin_can_logout(): void
    {
        $role = Role::firstOrCreate(['slug' => 'admin'], [
            'name' => 'Administrator',
            'is_system' => true,
        ]);

        $admin = User::firstOrCreate(['email' => 'logout-test@riseosolutions.com'], [
            'name' => 'Logout Admin',
            'password' => Hash::make('secret-password-123'),
            'status' => 'active',
        ]);

        if (! $admin->roles->contains($role->id)) {
            $admin->roles()->attach($role->id);
        }

        $response = $this->actingAs($admin)->post('/admin/logout');
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }
}
