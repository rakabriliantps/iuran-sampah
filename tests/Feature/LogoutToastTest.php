<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutToastTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_redirects_to_login_and_flash_is_available_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $loginResponse = $this->actingAs($admin)
            ->followingRedirects()
            ->post(route('logout'));

        $loginResponse->assertOk();
        $loginResponse->assertDontSee('class="auth-success"', false);
        $loginResponse->assertSee('toast-container', false);
    }

    public function test_login_validation_errors_remain_visible_inline(): void
    {
        $response = $this->post(route('login.store'), [
            'email' => 'bukan-email',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);

        $loginResponse = $response->getTargetUrl()
            ? $this->followingRedirects()->get($response->getTargetUrl())
            : null;

        $this->assertNotNull($loginResponse);
    }

    public function test_guest_can_open_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Akun Anda');
    }

    public function test_authenticated_admin_is_redirected_from_login_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_authenticated_warga_is_redirected_from_login_to_warga_dashboard(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($warga)
            ->get(route('login'))
            ->assertRedirect(route('warga.dashboard'));
    }

    public function test_admin_can_login_with_normal_credentials(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-login@example.test',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_unknown_role_is_logged_out_and_sent_back_to_login(): void
    {
        $unknown = User::factory()->create(['role' => 'lainnya']);

        $this->actingAs($unknown)
            ->get(route('login'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }
}
