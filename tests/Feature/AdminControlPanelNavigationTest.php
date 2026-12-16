<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LandingContentDefaults;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControlPanelNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_root_redirects_to_login_or_beranda_editor(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $admin = User::factory()->create();
        $this->actingAs($admin)->get('/admin')->assertRedirect(route('admin.beranda.edit'));
    }

    public function test_all_admin_cms_editors_expose_navbar_close_and_open_controls(): void
    {
        $admin = User::factory()->create();

        $editorRoutes = [
            'admin.beranda.edit',
            'admin.profil.edit',
            'admin.info-pelanggan.edit',
            'admin.berita.index',
            'admin.berita.create',
            'admin.kontak.edit',
            'admin.pesan-masuk.index',
            'admin.header-footer.edit',
        ];

        foreach ($editorRoutes as $routeName) {
            $this->actingAs($admin)->get(route($routeName))
                ->assertOk()
                ->assertSee('id="admin-sidebar"', false)
                ->assertSee('id="admin-nav"', false)
                ->assertSee('id="sidebar-mobile-toggle"', false)
                ->assertSee('id="sidebar-toggle-btn"', false)
                ->assertSee('id="sidebar-resize-handle"', false)
                ->assertSee('sticky top-0 z-40 lg:h-screen', false)
                ->assertSee('data-sidebar-item', false)
                ->assertSee('data-sidebar-label', false)
                ->assertDontSee('id="sidebar-desktop-close-btn"', false)
                ->assertDontSee('cursor-not-allowed', false);
        }
    }

    public function test_all_public_pages_include_mobile_navbar_toggle_controls(): void
    {
        $this->seed(ArticleSeeder::class);

        $publicRoutes = [
            route('home'),
            route('profil'),
            route('info-pelanggan'),
            route('berita'),
            route('berita.detail'),
            route('kontak'),
        ];

        foreach ($publicRoutes as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('id="mobile-menu-toggle"', false)
                ->assertSee('id="mobile-menu"', false);
        }
    }

    public function test_kontak_cms_update_syncs_landing_page_contact_section(): void
    {
        $admin = User::factory()->create();
        $defaults = LandingContentDefaults::kontak();
        $defaults['saluran']['call_center']['value'] = '(0771) 27777';
        $defaults['saluran']['email']['value'] = 'pengaduan@tirtakepri.co.id';
        $defaults['kantor_pusat']['alamat'] = 'Jl. Diponegoro No. 99, Tanjungpinang';

        $payload = [
            'action' => 'publish',
            'saluran' => $defaults['saluran'],
            'kantor_pusat' => [
                'alamat' => $defaults['kantor_pusat']['alamat'],
                'senin_kamis' => $defaults['kantor_pusat']['senin_kamis'],
                'jumat' => $defaults['kantor_pusat']['jumat'],
                'urc' => $defaults['kantor_pusat']['urc'],
            ],
            'formulir' => $defaults['formulir'],
            'cabang' => array_map(
                fn (array $branch): array => [
                    'nama' => $branch['nama'],
                    'alamat' => $branch['alamat'],
                ],
                $defaults['cabang'],
            ),
        ];

        $this->actingAs($admin)
            ->put(route('admin.kontak.update'), $payload)
            ->assertRedirect(route('admin.kontak.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('(0771) 27777')
            ->assertSee('pengaduan@tirtakepri.co.id')
            ->assertSee('Jl. Diponegoro No. 99, Tanjungpinang');
    }
}
