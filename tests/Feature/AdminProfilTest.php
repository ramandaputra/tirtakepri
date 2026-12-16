<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LandingContentDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_profil_editor(): void
    {
        $this->get(route('admin.profil.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.profil.update'), $this->basePayload('publish'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_profil_editor_renders_with_default_content(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.profil.edit'));

        $response->assertOk()
            ->assertViewIs('admin.edit-profil')
            ->assertSee('Edit Halaman Profil')
            ->assertSee('Ir. H. Abdul Kholik Fajdawani, M. M.')
            ->assertSee('Pusat Informasi dan Pelaporan')
            ->assertSee('Waduk Sei Pulai')
            ->assertSee(route('admin.beranda.edit'), false)
            ->assertSee('Simpan &amp; Terbitkan Profil', false)
            ->assertSee('Keluar');
    }

    public function test_admin_can_save_draft_without_modifying_public_profil(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('draft');
        $payload['identitas']['judul'] = 'Judul Draf Profil Tirta Kepri';
        $payload['direksi']['nama'] = 'Dr. Budi Santoso, S.T.';

        $response = $this->actingAs($admin)->put(route('admin.profil.update'), $payload);

        $response->assertRedirect(route('admin.profil.edit'));
        $response->assertSessionHas('status', 'Draf perubahan Profil tersimpan.');

        $this->actingAs($admin)->get(route('admin.profil.edit'))
            ->assertOk()
            ->assertSee('Judul Draf Profil Tirta Kepri')
            ->assertSee('Dr. Budi Santoso, S.T.')
            ->assertSee('Draf Tersimpan');

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('Melayani Kebutuhan Air Minum Masyarakat Kepulauan Riau')
            ->assertSee('Ir. H. Abdul Kholik Fajdawani, M. M.')
            ->assertDontSee('Judul Draf Profil Tirta Kepri');
    }

    public function test_admin_can_publish_updates_and_upload_images_to_public_profil(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $payload = $this->basePayload('publish');
        $payload['identitas']['judul'] = 'Transformasi Layanan Air Minum Kepri';
        $payload['identitas']['tahun_berdiri'] = '1984';
        $payload['visi_misi']['visi'] = 'Menjadi BUMD Air Minum Unggulan di Wilayah Perbatasan Kepri.';
        $payload['visi_misi']['misi'][0] = 'Menjaga kontinuitas aliran air bersih 24 jam ke pelanggan.';
        $payload['direksi']['nama'] = 'Ir. Ratna Dewi, M.Si.';
        $payload['direksi']['bidang'][0] = 'Umum & Kesekretariatan';
        $payload['direksi']['bidang'][5] = 'Pusat Data & Pelaporan Digital';
        $payload['infrastruktur']['units'][2] = 'Cabang Kijang Baru';
        $payload['infrastruktur']['wilayah_layanan'] = 'Tanjungpinang, Bintan Timur, dan Bintan Utara';

        $sampleImage = file_get_contents(public_path('images/Kolong Enam.png'));
        $this->assertNotFalse($sampleImage);

        $payload['identitas_image'] = UploadedFile::fake()->createWithContent('kantor.png', $sampleImage);
        $payload['direksi_image'] = UploadedFile::fake()->createWithContent('direktur.png', $sampleImage);

        $response = $this->actingAs($admin)->put(route('admin.profil.update'), $payload);

        $response->assertRedirect(route('admin.profil.edit'));
        $response->assertSessionHas('status', 'Konten halaman Profil berhasil diterbitkan ke situs publik.');

        $storedFiles = Storage::disk('public')->files('profil');
        $this->assertCount(2, $storedFiles);

        $profilResponse = $this->get(route('profil'));
        $profilResponse->assertOk()
            ->assertSee('Transformasi Layanan Air Minum Kepri')
            ->assertSee('1984')
            ->assertSee('Menjadi BUMD Air Minum Unggulan di Wilayah Perbatasan Kepri.')
            ->assertSee('Menjaga kontinuitas aliran air bersih 24 jam ke pelanggan.')
            ->assertSee('Ir. Ratna Dewi, M.Si.')
            ->assertSee('Umum &amp; Kesekretariatan', false)
            ->assertSee('Pusat Data &amp; Pelaporan Digital', false)
            ->assertSee('Cabang Kijang Baru')
            ->assertSee('Tanjungpinang, Bintan Timur, dan Bintan Utara');

        foreach ($storedFiles as $file) {
            $profilResponse->assertSee('/storage/'.$file, false);
        }
    }

    public function test_admin_profil_validates_required_fields(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['identitas']['judul'] = '';
        $payload['visi_misi']['misi'] = ['Satu poin saja'];
        $payload['direksi']['bidang'][0] = '';
        $payload['infrastruktur']['units'][0] = '';

        $response = $this->actingAs($admin)
            ->from(route('admin.profil.edit'))
            ->put(route('admin.profil.update'), $payload);

        $response->assertRedirect(route('admin.profil.edit'));
        $response->assertSessionHasErrors([
            'identitas.judul',
            'visi_misi.misi',
            'direksi.bidang.0',
            'infrastruktur.units.0',
        ]);
    }

    /**
     * Build a valid Profil CMS update payload from defaults.
     *
     * @return array<string, mixed>
     */
    private function basePayload(string $action): array
    {
        $defaults = LandingContentDefaults::profil();

        return [
            'action' => $action,
            'identitas' => [
                'judul' => $defaults['identitas']['judul'],
                'deskripsi' => $defaults['identitas']['deskripsi'],
                'tahun_berdiri' => $defaults['identitas']['tahun_berdiri'],
                'pelanggan_aktif' => $defaults['identitas']['pelanggan_aktif'],
                'kapasitas_produksi' => $defaults['identitas']['kapasitas_produksi'],
            ],
            'visi_misi' => $defaults['visi_misi'],
            'direksi' => [
                'nama' => $defaults['direksi']['nama'],
                'kutipan' => $defaults['direksi']['kutipan'],
                'bidang' => array_map(
                    fn (array $bidang): string => $bidang['nama'],
                    $defaults['direksi']['bidang'],
                ),
            ],
            'infrastruktur' => [
                'units' => array_map(
                    fn (array $unit): string => $unit['nama'],
                    $defaults['infrastruktur']['units'],
                ),
                'wilayah_layanan' => $defaults['infrastruktur']['wilayah_layanan'],
            ],
        ];
    }
}
