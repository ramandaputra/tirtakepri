<?php

namespace Tests\Feature;

use App\Models\LandingContent;
use App\Models\User;
use App\Support\LandingContentDefaults;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertViewIs('auth.login')
            ->assertSee('/images/favicon.png', false)
            ->assertSee('/images/logo.png', false)
            ->assertSee('/images/herobg.png', false)
            ->assertDontSee('lh3.googleusercontent.com', false)
            ->assertSee('Masuk ke Control Panel')
            ->assertSee('id="admin-login-form"', false)
            ->assertSee('id="login-username"', false)
            ->assertSee('id="login-password"', false)
            ->assertSee('id="toggle-password-btn"', false);
    }

    public function test_admin_seeder_creates_tirtrskp_account_with_expected_password(): void
    {
        $this->seed(AdminUserSeeder::class);

        $user = User::query()->where('username', 'tirtrskp')->first();

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('Pusimpel.0104', $user->password));
    }

    public function test_admin_can_login_with_valid_username_and_password(): void
    {
        $this->seed(AdminUserSeeder::class);

        $response = $this->post(route('login.store'), [
            'username' => 'tirtrskp',
            'password' => 'Pusimpel.0104',
        ]);

        $response->assertRedirect(route('admin.beranda.edit'));
        $this->assertAuthenticated();
    }

    public function test_admin_can_login_with_case_insensitive_username(): void
    {
        $this->seed(AdminUserSeeder::class);

        $response = $this->post(route('login.store'), [
            'username' => 'Tirtrskp',
            'password' => 'Pusimpel.0104',
        ]);

        $response->assertRedirect(route('admin.beranda.edit'));
        $this->assertAuthenticated();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->seed(AdminUserSeeder::class);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'tirtrskp',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_validates_required_username_and_password(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => '',
            'password' => '',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username', 'password']);
        $this->assertGuest();
    }

    public function test_authenticated_user_visiting_login_redirects_to_admin_beranda(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.beranda.edit'));
    }

    public function test_authenticated_admin_can_logout(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Anda telah keluar dari Panel Admin CMS.');
        $this->assertGuest();
    }

    public function test_login_page_background_follows_published_beranda_hero_image(): void
    {
        $customPayload = LandingContentDefaults::beranda();
        $customPayload['hero']['image'] = '/images/SEI PULAI.png';

        LandingContent::saveContent('beranda', 'publish', $customPayload, LandingContentDefaults::beranda());

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('/images/SEI PULAI.png', false);
    }
}
