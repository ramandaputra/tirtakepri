<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LandingContentDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBerandaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_beranda_editor(): void
    {
        $this->get(route('admin.beranda.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.beranda.update'), $this->basePayload('publish'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_beranda_editor_renders_with_default_content(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.beranda.edit'));

        $response->assertOk()
            ->assertViewIs('admin.edit-beranda')
            ->assertSee('Edit Konten Halaman Beranda')
            ->assertSee('18.907')
            ->assertSee('Wilayah Tanjungpinang')
            ->assertSee('2.703')
            ->assertSee('Wilayah Tanjung Uban')
            ->assertSee('1.422')
            ->assertSee('Wilayah Kijang')
            ->assertSee('Waduk Sei Pulai')
            ->assertSee('Waduk Sei Gesek')
            ->assertSee('Waduk Sei Jago')
            ->assertSee('Waduk Kolong Enam')
            ->assertSee('Simpan &amp; Terbitkan Beranda', false)
            ->assertSee('Keluar');
    }

    public function test_admin_can_save_draft_without_modifying_public_beranda(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('draft');
        $payload['hero']['headline'] = 'Judul Draf Uji Coba Tirta Kepri';
        $payload['waduk']['items'][0]['tinggi_muka_air'] = '+3,10 m';
        $payload['waduk']['items'][1]['tinggi_muka_air'] = '-0,45 m';

        $response = $this->actingAs($admin)->put(route('admin.beranda.update'), $payload);

        $response->assertRedirect(route('admin.beranda.edit'));
        $response->assertSessionHas('status', 'Draf perubahan Beranda tersimpan.');

        $this->actingAs($admin)->get(route('admin.beranda.edit'))
            ->assertOk()
            ->assertSee('Judul Draf Uji Coba Tirta Kepri')
            ->assertSee('3.10 m')
            ->assertDontSee('+3.10 m')
            ->assertSee('-0.45 m')
            ->assertSee('Draf Tersimpan');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Air Bersih Berkualitas untuk Masyarakat Kepulauan Riau')
            ->assertDontSee('Judul Draf Uji Coba Tirta Kepri');
    }

    public function test_admin_can_publish_updates_and_upload_images_to_public_beranda(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $payload = $this->basePayload('publish');
        $payload['hero']['headline'] = 'Air Minum Terpercaya untuk Warga Kepri';
        $payload['waduk']['items'][2]['tinggi_muka_air'] = '1.95 m';
        $payload['waduk']['items'][3]['tinggi_muka_air'] = '-0.25 m';
        $payload['waduk']['items'][2]['status'] = 'Normal';

        $sampleImage = file_get_contents(public_path('images/SEI PULAI.png'));
        $this->assertNotFalse($sampleImage);

        $payload['hero_image'] = UploadedFile::fake()->createWithContent('hero.png', $sampleImage);
        $payload['waduk_images'] = [
            0 => UploadedFile::fake()->createWithContent('waduk-1.png', $sampleImage),
        ];

        $response = $this->actingAs($admin)->put(route('admin.beranda.update'), $payload);

        $response->assertRedirect(route('admin.beranda.edit'));
        $response->assertSessionHas('status', 'Konten halaman Beranda berhasil diterbitkan ke situs publik.');

        $storedFiles = Storage::disk('public')->files('beranda');
        $this->assertCount(2, $storedFiles);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk()
            ->assertSee('Air Minum Terpercaya untuk Warga Kepri')
            ->assertSee('1.95 m')
            ->assertDontSee('+1.95 m')
            ->assertSee('-0.25 m');

        foreach ($storedFiles as $file) {
            $homeResponse->assertSee('/storage/'.$file, false);
        }
    }

    public function test_admin_beranda_validates_required_and_enum_fields(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['hero']['headline'] = '';
        $payload['waduk']['items'][0]['status'] = 'InvalidStatus';

        $response = $this->actingAs($admin)
            ->from(route('admin.beranda.edit'))
            ->put(route('admin.beranda.update'), $payload);

        $response->assertRedirect(route('admin.beranda.edit'));
        $response->assertSessionHasErrors(['hero.headline', 'waduk.items.0.status']);
    }

    public function test_admin_can_save_draft_and_publish_extended_beranda_sections_and_mitra(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $draftPayload = $this->basePayload('draft');
        $draftPayload['info_pelanggan']['badge'] = 'Draf Info Layanan';
        $draftPayload['info_pelanggan']['judul'] = 'Draf Judul Info Distribusi';
        $draftPayload['info_pelanggan']['deskripsi'] = 'Draf deskripsi tagihan dan gangguan.';
        $draftPayload['info_pelanggan']['gangguan_judul'] = 'Draf Kartu Gangguan';
        $draftPayload['info_pelanggan']['gangguan_subjudul'] = 'Draf subjudul kartu gangguan';
        $draftPayload['profil']['badge'] = 'Draf Profil Singkat';
        $draftPayload['profil']['isi_sekunder'] = 'Draf paragraf lanjutan profil beranda.';
        $draftPayload['profil']['metrics_judul'] = 'Draf pengantar metrik pelanggan beranda';
        $draftPayload['waduk']['badge'] = 'Draf Sumber Air';
        $draftPayload['mitra'] = [
            'has_items' => '1',
            'badge' => 'Draf Jejaring Mitra',
            'judul' => 'Draf Mitra Resmi',
            'deskripsi' => 'Draf deskripsi mitra pembayaran.',
            'items' => [
                ['nama' => 'Mitra Draf Satu', 'existing_image' => '/images/mitra/mitra-1.png'],
            ],
        ];
        $draftPayload['berita_section'] = [
            'badge' => 'Draf Berita',
            'judul' => 'Draf Tajuk Kabar Beranda',
            'cta_label' => 'Draf Arsip Berita',
        ];
        $draftPayload['kontak_section'] = [
            'badge' => 'Draf Hubungi',
            'judul' => 'Draf Judul Kontak Beranda',
            'deskripsi' => 'Draf pengantar kontak di halaman beranda.',
            'form_judul' => 'Draf Judul Formulir Beranda',
        ];

        $this->actingAs($admin)->put(route('admin.beranda.update'), $draftPayload)
            ->assertRedirect(route('admin.beranda.edit'))
            ->assertSessionHas('status', 'Draf perubahan Beranda tersimpan.');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Draf Judul Info Distribusi')
            ->assertDontSee('Draf Tajuk Kabar Beranda')
            ->assertDontSee('Mitra Draf Satu');

        $this->actingAs($admin)->get(route('admin.beranda.edit'))
            ->assertOk()
            ->assertSee('Draf Judul Info Distribusi')
            ->assertSee('Mitra Draf Satu')
            ->assertSee('Draf Judul Formulir Beranda');

        $sampleLogo = file_get_contents(public_path('images/logo.png'));
        $this->assertNotFalse($sampleLogo);

        $publishPayload = $draftPayload;
        $publishPayload['action'] = 'publish';
        $publishPayload['info_pelanggan']['badge'] = 'Pusat Tagihan';
        $publishPayload['info_pelanggan']['judul'] = 'Cek Rekening & Status Pasokan';
        $publishPayload['info_pelanggan']['deskripsi'] = 'Pantau tagihan rekening air bulanan secara transparan.';
        $publishPayload['info_pelanggan']['gangguan_judul'] = 'Kondisi Aliran Air';
        $publishPayload['info_pelanggan']['gangguan_subjudul'] = 'Informasi jaringan distribusi terbaru';
        $publishPayload['profil']['badge'] = 'Tentang Tirta Kepri';
        $publishPayload['profil']['isi_sekunder'] = 'Terus berinovasi memperluas jangkauan air minum sehat.';
        $publishPayload['profil']['metrics_judul'] = 'Melayani ribuan sambungan rumah tangga aktif';
        $publishPayload['waduk']['badge'] = 'Monitoring Waduk';
        $publishPayload['mitra'] = [
            'has_items' => '1',
            'badge' => 'Kolaborasi Resmi',
            'judul' => 'Mitra Strategis Kami',
            'deskripsi' => 'Jaringan perbankan dan mitra pembayaran tepercaya.',
            'items' => [
                ['nama' => 'Bank Riau Kepri Syariah', 'existing_image' => '/images/mitra/mitra-4.png'],
                ['nama' => 'Mitra Baru Kepulauan Riau', 'existing_image' => '/images/logo.png'],
            ],
        ];
        $publishPayload['mitra_images'] = [
            1 => UploadedFile::fake()->createWithContent('mitra-baru.png', $sampleLogo),
        ];
        $publishPayload['berita_section'] = [
            'badge' => 'Warta Perusahaan',
            'judul' => 'Informasi & Pengumuman Terbaru',
            'cta_label' => 'Buka Arsip Lengkap',
        ];
        $publishPayload['kontak_section'] = [
            'badge' => 'Saluran Pengaduan',
            'judul' => 'Hubungi Tim Layanan Pelanggan',
            'deskripsi' => 'Laporkan gangguan pipa langsung melalui formulir resmi.',
            'form_judul' => 'Formulir Aduan Pelanggan',
        ];

        $this->actingAs($admin)->put(route('admin.beranda.update'), $publishPayload)
            ->assertRedirect(route('admin.beranda.edit'))
            ->assertSessionHas('status', 'Konten halaman Beranda berhasil diterbitkan ke situs publik.');

        $storedMitraFiles = Storage::disk('public')->files('beranda/mitra');
        $this->assertCount(1, $storedMitraFiles);

        $homeResponse = $this->get(route('home'))->assertOk();
        $homeResponse
            ->assertSee('Pusat Tagihan')
            ->assertSee('Cek Rekening &amp; Status Pasokan', false)
            ->assertSee('Pantau tagihan rekening air bulanan secara transparan.')
            ->assertSee('Kondisi Aliran Air')
            ->assertSee('Informasi jaringan distribusi terbaru')
            ->assertSee('Tentang Tirta Kepri')
            ->assertSee('Terus berinovasi memperluas jangkauan air minum sehat.')
            ->assertSee('Melayani ribuan sambungan rumah tangga aktif')
            ->assertSee('Monitoring Waduk')
            ->assertSee('Kolaborasi Resmi')
            ->assertSee('Mitra Strategis Kami')
            ->assertSee('Mitra Baru Kepulauan Riau')
            ->assertDontSee('Logo Mitra Sepulsa')
            ->assertSee('/storage/'.$storedMitraFiles[0], false)
            ->assertSee('Warta Perusahaan')
            ->assertSee('Informasi &amp; Pengumuman Terbaru', false)
            ->assertSee('Buka Arsip Lengkap')
            ->assertSee('Saluran Pengaduan')
            ->assertSee('Hubungi Tim Layanan Pelanggan')
            ->assertSee('Formulir Aduan Pelanggan');
    }

    /**
     * Build a valid CMS update payload from defaults.
     *
     * @return array<string, mixed>
     */
    private function basePayload(string $action): array
    {
        $defaults = LandingContentDefaults::beranda();

        return [
            'action' => $action,
            'hero' => [
                'badge' => $defaults['hero']['badge'],
                'headline' => $defaults['hero']['headline'],
                'subheadline' => $defaults['hero']['subheadline'],
                'cta_1' => $defaults['hero']['cta_1'],
                'cta_2' => $defaults['hero']['cta_2'],
            ],
            'quick_services' => array_map(
                fn (array $item): array => [
                    'title' => $item['title'],
                    'description' => $item['description'],
                ],
                $defaults['quick_services'],
            ),
            'info_pelanggan' => $defaults['info_pelanggan'],
            'profil' => [
                'judul' => $defaults['profil']['judul'],
                'isi' => $defaults['profil']['isi'],
                'metrics' => $defaults['profil']['metrics'],
            ],
            'waduk' => [
                'judul' => $defaults['waduk']['judul'],
                'deskripsi' => $defaults['waduk']['deskripsi'],
                'items' => array_map(
                    fn (array $item): array => [
                        'nama' => $item['nama'],
                        'tinggi_muka_air' => $item['tinggi_muka_air'],
                        'status' => $item['status'],
                    ],
                    $defaults['waduk']['items'],
                ),
            ],
        ];
    }
}
