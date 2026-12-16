<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LandingContentDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHeaderFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_header_footer_editor(): void
    {
        $this->get(route('admin.header-footer.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.header-footer.update'), $this->basePayload('publish'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_header_footer_editor_renders_with_default_content(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.header-footer.edit'));

        $response->assertOk()
            ->assertViewIs('admin.edit-header-footer')
            ->assertSee('Edit Header &amp; Footer Global', false)
            ->assertSee('Global 5 Halaman')
            ->assertSee('Perumda Air Minum')
            ->assertSee(route('admin.beranda.edit'), false)
            ->assertSee(route('admin.profil.edit'), false)
            ->assertSee(route('admin.info-pelanggan.edit'), false)
            ->assertSee(route('admin.berita.index'), false)
            ->assertSee(route('admin.kontak.edit'), false)
            ->assertSee('Simpan Header &amp; Footer', false)
            ->assertSee('Keluar');
    }

    public function test_admin_can_save_draft_without_modifying_global_public_pages(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('draft');
        $payload['header']['cta_label'] = 'Tagihan Draf';
        $payload['footer']['hak_cipta'] = '© 2027 Draf Tirta Kepri';

        $response = $this->actingAs($admin)->put(route('admin.header-footer.update'), $payload);

        $response->assertRedirect(route('admin.header-footer.edit'));
        $response->assertSessionHas('status', 'Draf perubahan Header & Footer tersimpan.');

        $this->actingAs($admin)->get(route('admin.header-footer.edit'))
            ->assertOk()
            ->assertSee('Tagihan Draf')
            ->assertSee('© 2027 Draf Tirta Kepri')
            ->assertSee('Draf Tersimpan');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Simulasi Tagihan')
            ->assertDontSee('Tagihan Draf')
            ->assertDontSee('© 2027 Draf Tirta Kepri');
    }

    public function test_admin_can_publish_header_footer_updates_across_all_public_pages(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $payload = $this->basePayload('publish');
        $payload['header']['nama_instansi'] = 'BUMD Air Minum';
        $payload['header']['subjudul_brand'] = 'Tirta Kepri Baru';
        $payload['header']['top_bar_kiri'] = 'Pengaduan 24 Jam: (0771) 29000';
        $payload['header']['cta_label'] = 'Portal Pelanggan';
        $payload['navbar'][1]['label'] = 'Tentang Kami';
        unset($payload['navbar'][2]['visible']); // Hide Info Pelanggan tab from main navbar
        $payload['footer']['deskripsi'] = 'Deskripsi footer baru untuk seluruh wilayah Kepulauan Riau.';
        $payload['footer']['kantor']['alamat'] = 'Jl. Raya Dompak No. 1, Tanjungpinang';
        $payload['footer']['kantor']['telepon'] = '(0771) 29000';
        $payload['footer']['kantor']['peta_url'] = 'https://maps.google.com/?q=Dompak+Tanjungpinang';
        $payload['footer']['hak_cipta'] = '© 2027 Perumda Air Minum Tirta Kepri Resmi.';

        $sampleImage = file_get_contents(public_path('images/Kolong Enam.png'));
        $this->assertNotFalse($sampleImage);
        $payload['logo_image'] = UploadedFile::fake()->createWithContent('logo-baru.png', $sampleImage);

        $response = $this->actingAs($admin)->put(route('admin.header-footer.update'), $payload);

        $response->assertRedirect(route('admin.header-footer.edit'));
        $response->assertSessionHas('status', 'Pengaturan Header & Footer global berhasil disimpan ke seluruh halaman situs.');

        $storedFiles = Storage::disk('public')->files('header-footer');
        $this->assertCount(1, $storedFiles);
        $logoPath = '/storage/'.$storedFiles[0];

        foreach ([route('home'), route('profil'), route('berita'), route('kontak')] as $publicUrl) {
            $pageResponse = $this->get($publicUrl);
            $pageResponse->assertOk()
                ->assertSee('BUMD Air Minum')
                ->assertSee('Tirta Kepri Baru')
                ->assertSee('Pengaduan 24 Jam: (0771) 29000')
                ->assertSee('Portal Pelanggan')
                ->assertSee('Tentang Kami')
                ->assertDontSee('data-nav-tab="info-pelanggan"', false)
                ->assertSee('Deskripsi footer baru untuk seluruh wilayah Kepulauan Riau.')
                ->assertSee('Jl. Raya Dompak No. 1, Tanjungpinang')
                ->assertSee('https://maps.google.com/?q=Dompak+Tanjungpinang', false)
                ->assertSee('© 2027 Perumda Air Minum Tirta Kepri Resmi.')
                ->assertSee($logoPath, false);
        }
    }

    public function test_admin_header_footer_validates_required_and_url_fields(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['header']['nama_instansi'] = '';
        $payload['footer']['kantor']['peta_url'] = 'bukan-url-valid';
        $payload['footer']['hak_cipta'] = '';

        $response = $this->actingAs($admin)
            ->from(route('admin.header-footer.edit'))
            ->put(route('admin.header-footer.update'), $payload);

        $response->assertRedirect(route('admin.header-footer.edit'));
        $response->assertSessionHasErrors([
            'header.nama_instansi',
            'footer.kantor.peta_url',
            'footer.hak_cipta',
        ]);
    }

    public function test_admin_can_save_draft_and_publish_cta_url_tagline_sosial_and_pasang_baru_modal(): void
    {
        $admin = User::factory()->create();

        $draftPayload = $this->basePayload('draft');
        $draftPayload['header']['cta_url'] = 'https://tirtakepri.co.id/draf-tarif';
        $draftPayload['footer']['tagline'] = 'Tagline Draf Global';
        $draftPayload['sosial'] = [
            'instagram' => 'https://instagram.com/draf_tirtakepri',
            'facebook' => 'https://facebook.com/draf_tirtakepri',
            'twitter' => 'https://x.com/draf_tirtakepri',
        ];
        $draftPayload['pasang_baru_modal'] = [
            'judul' => 'Judul Modal Draf',
            'pesan' => 'Isi pesan pop-up draf pasang baru.',
        ];

        $this->actingAs($admin)->put(route('admin.header-footer.update'), $draftPayload)
            ->assertRedirect(route('admin.header-footer.edit'))
            ->assertSessionHas('status', 'Draf perubahan Header & Footer tersimpan.');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Tagline Draf Global')
            ->assertDontSee('Judul Modal Draf');

        $this->actingAs($admin)->get(route('admin.header-footer.edit'))
            ->assertOk()
            ->assertSee('Tagline Draf Global')
            ->assertSee('Judul Modal Draf');

        $publishPayload = $draftPayload;
        $publishPayload['action'] = 'publish';
        $publishPayload['header']['cta_url'] = 'https://tirtakepri.co.id/simulasi-baru';
        $publishPayload['footer']['tagline'] = 'Pelayanan Prima Sepanjang Masa';
        $publishPayload['sosial'] = [
            'instagram' => 'https://instagram.com/tirtakepri_official',
            'facebook' => 'https://facebook.com/tirtakepri_official',
            'twitter' => 'https://x.com/tirtakepri_official',
        ];
        $publishPayload['pasang_baru_modal'] = [
            'judul' => 'Informasi Pasang Baru Terkini',
            'pesan' => 'Kunjungi loket kantor pusat pada jam kerja untuk registrasi.',
        ];

        $this->actingAs($admin)->put(route('admin.header-footer.update'), $publishPayload)
            ->assertRedirect(route('admin.header-footer.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://tirtakepri.co.id/simulasi-baru', false)
            ->assertSee('Pelayanan Prima Sepanjang Masa')
            ->assertSee('https://instagram.com/tirtakepri_official', false)
            ->assertSee('https://facebook.com/tirtakepri_official', false)
            ->assertSee('https://x.com/tirtakepri_official', false)
            ->assertSee('Informasi Pasang Baru Terkini')
            ->assertSee('Kunjungi loket kantor pusat pada jam kerja untuk registrasi.');

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('https://instagram.com/tirtakepri_official', false);
    }

    /**
     * Build a valid Header & Footer CMS update payload from defaults.
     *
     * @return array<string, mixed>
     */
    private function basePayload(string $action): array
    {
        $defaults = LandingContentDefaults::headerFooter();

        return [
            'action' => $action,
            'header' => [
                'nama_instansi' => $defaults['header']['nama_instansi'],
                'subjudul_brand' => $defaults['header']['subjudul_brand'],
                'top_bar_kiri' => $defaults['header']['top_bar_kiri'],
                'top_bar_kanan' => $defaults['header']['top_bar_kanan'],
                'cta_label' => $defaults['header']['cta_label'],
            ],
            'navbar' => array_map(
                fn (array $item): array => [
                    'label' => $item['label'],
                    'visible' => $item['visible'] ? '1' : '0',
                ],
                $defaults['navbar'],
            ),
            'footer' => $defaults['footer'],
        ];
    }
}
