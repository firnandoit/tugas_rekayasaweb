<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPermissions();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_active_user_can_login(): void
    {
        $user = $this->userWithRole('Super Admin');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->userWithRole('Admin');
        $user->update(['is_active' => false]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = $this->userWithRole('Admin');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah-total',
        ]);

        $this->assertGuest();
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_admin_area_requires_authentication(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect('/login');
    }

    public function test_user_can_logout(): void
    {
        $user = $this->userWithRole('Admin');

        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_inactive_session_is_kicked_out_by_middleware(): void
    {
        $user = $this->userWithRole('Admin');
        $user->update(['is_active' => false]);

        $this->actingAs(User::find($user->id))
            ->get(route('admin.dashboard'))
            ->assertRedirect('/login');
    }
}
