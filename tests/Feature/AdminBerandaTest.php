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
                        'lokasi' => $item['lokasi'],
                        'tinggi_muka_air' => $item['tinggi_muka_air'],
                        'status' => $item['status'],
                    ],
                    $defaults['waduk']['items'],
                ),
            ],
        ];
    }
}
