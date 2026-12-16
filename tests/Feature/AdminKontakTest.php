<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LandingContentDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminKontakTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_kontak_editor(): void
    {
        $this->get(route('admin.kontak.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.kontak.update'), $this->basePayload('publish'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_kontak_editor_renders_with_default_content(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.kontak.edit'));

        $response->assertOk()
            ->assertViewIs('admin.edit-kontak')
            ->assertSee('Edit Halaman Kontak')
            ->assertSee('(0771) 21574')
            ->assertSee('+62 812-7018-2886')
            ->assertSee('perumda@tirtakepri.co.id')
            ->assertSee('Kantor Cabang Kijang')
            ->assertSee(route('admin.beranda.edit'), false)
            ->assertSee(route('admin.profil.edit'), false)
            ->assertSee(route('admin.info-pelanggan.edit'), false)
            ->assertSee('Simpan &amp; Terbitkan Kontak', false)
            ->assertSee('Keluar');
    }

    public function test_admin_can_save_draft_without_modifying_public_kontak(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('draft');
        $payload['saluran']['call_center']['value'] = '(0771) 29999';
        $payload['formulir']['judul'] = 'Judul Draf Formulir Kontak';

        $response = $this->actingAs($admin)->put(route('admin.kontak.update'), $payload);

        $response->assertRedirect(route('admin.kontak.edit'));
        $response->assertSessionHas('status', 'Draf perubahan Kontak tersimpan.');

        $this->actingAs($admin)->get(route('admin.kontak.edit'))
            ->assertOk()
            ->assertSee('(0771) 29999')
            ->assertSee('Judul Draf Formulir Kontak')
            ->assertSee('Draf Tersimpan');

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('(0771) 21574')
            ->assertSee('Kirim Pesan atau Laporan Gangguan')
            ->assertDontSee('(0771) 29999');
    }

    public function test_admin_can_publish_updates_and_upload_image_to_public_kontak(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $payload = $this->basePayload('publish');
        $payload['saluran']['call_center']['value'] = '(0771) 25000';
        $payload['saluran']['whatsapp']['value'] = '+62 812-7700-9900';
        $payload['saluran']['email']['value'] = 'humas@tirtakepri.co.id';
        $payload['kantor_pusat']['alamat'] = 'Jl. Soekarno-Hatta No. 88, Tanjungpinang 29125';
        $payload['kantor_pusat']['senin_kamis'] = '07.30 – 16.00 WIB';
        $payload['formulir']['judul'] = 'Formulir Layanan & Pengaduan Terpadu';
        $payload['formulir']['kategori'] = 'Laporan Kebocoran | Pasang Baru Digital';
        $payload['formulir']['pesan_konfirmasi'] = 'Laporan Anda telah tercatat di sistem pengaduan.';
        $payload['cabang'][1]['nama'] = 'Kantor Cabang Bintan Timur Baru';

        $sampleImage = file_get_contents(public_path('images/Kolong Enam.png'));
        $this->assertNotFalse($sampleImage);
        $payload['kantor_image'] = UploadedFile::fake()->createWithContent('kantor-kontak.png', $sampleImage);

        $response = $this->actingAs($admin)->put(route('admin.kontak.update'), $payload);

        $response->assertRedirect(route('admin.kontak.edit'));
        $response->assertSessionHas('status', 'Konten halaman Kontak berhasil diterbitkan ke situs publik.');

        $storedFiles = Storage::disk('public')->files('kontak');
        $this->assertCount(1, $storedFiles);

        $kontakResponse = $this->get(route('kontak'));
        $kontakResponse->assertOk()
            ->assertSee('(0771) 25000')
            ->assertSee('+62 812-7700-9900')
            ->assertSee('humas@tirtakepri.co.id')
            ->assertSee('Jl. Soekarno-Hatta No. 88, Tanjungpinang 29125')
            ->assertSee('07.30 – 16.00 WIB')
            ->assertSee('Formulir Layanan &amp; Pengaduan Terpadu', false)
            ->assertSee('Laporan Kebocoran')
            ->assertSee('Pasang Baru Digital')
            ->assertSee('Laporan Anda telah tercatat di sistem pengaduan.')
            ->assertSee('Kantor Cabang Bintan Timur Baru');

        foreach ($storedFiles as $file) {
            $kontakResponse->assertSee('/storage/'.$file, false);
        }
    }

    public function test_admin_kontak_validates_required_and_email_fields(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['saluran']['call_center']['value'] = '';
        $payload['saluran']['email']['value'] = 'bukan-email-valid';
        $payload['cabang'][0]['nama'] = '';

        $response = $this->actingAs($admin)
            ->from(route('admin.kontak.edit'))
            ->put(route('admin.kontak.update'), $payload);

        $response->assertRedirect(route('admin.kontak.edit'));
        $response->assertSessionHasErrors([
            'saluran.call_center.value',
            'saluran.email.value',
            'cabang.0.nama',
        ]);
    }

    public function test_admin_can_save_draft_and_publish_kontak_banner_form_intro_and_cabang_labels(): void
    {
        $admin = User::factory()->create();

        $draftPayload = $this->basePayload('draft');
        $draftPayload['banner'] = [
            'breadcrumb' => 'Draf Hubungi',
            'judul' => 'Draf Banner Halaman Kontak',
            'deskripsi' => 'Draf deskripsi pengaduan halaman kontak.',
        ];
        $draftPayload['formulir']['deskripsi'] = 'Draf instruksi formulir pengaduan kontak.';
        $draftPayload['cabang_section'] = [
            'badge' => 'Draf Cabang',
            'judul' => 'Draf Judul Jaringan Kantor',
        ];
        $draftPayload['cabang'][0]['wilayah'] = 'Area Pusat Draf';
        $draftPayload['cabang'][0]['maps_url'] = 'https://maps.google.com/?cid=111111';

        $this->actingAs($admin)->put(route('admin.kontak.update'), $draftPayload)
            ->assertRedirect(route('admin.kontak.edit'))
            ->assertSessionHas('status', 'Draf perubahan Kontak tersimpan.');

        $this->get(route('kontak'))
            ->assertOk()
            ->assertDontSee('Draf Banner Halaman Kontak');

        $this->actingAs($admin)->get(route('admin.kontak.edit'))
            ->assertOk()
            ->assertSee('Draf Banner Halaman Kontak')
            ->assertSee('Area Pusat Draf');

        $publishPayload = $draftPayload;
        $publishPayload['action'] = 'publish';
        $publishPayload['banner'] = [
            'breadcrumb' => 'Pusat Kontak',
            'judul' => 'Layanan Pengaduan & Informasi Tirta Kepri',
            'deskripsi' => 'Terhubung langsung dengan kantor pelayanan kami.',
        ];
        $publishPayload['formulir']['deskripsi'] = 'Silakan lengkapi formulir di bawah untuk respons cepat.';
        $publishPayload['cabang_section'] = [
            'badge' => 'Kantor Pelayanan',
            'judul' => 'Daftar Unit Pelayanan Wilayah',
        ];
        $publishPayload['cabang'][0]['wilayah'] = 'Zona Tanjungpinang Kota';
        $publishPayload['cabang'][0]['maps_url'] = 'https://maps.google.com/?cid=9999999';

        $this->actingAs($admin)->put(route('admin.kontak.update'), $publishPayload)
            ->assertRedirect(route('admin.kontak.edit'));

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('Pusat Kontak')
            ->assertSee('Layanan Pengaduan &amp; Informasi Tirta Kepri', false)
            ->assertSee('Terhubung langsung dengan kantor pelayanan kami.')
            ->assertSee('Silakan lengkapi formulir di bawah untuk respons cepat.')
            ->assertSee('Kantor Pelayanan')
            ->assertSee('Daftar Unit Pelayanan Wilayah')
            ->assertSee('Zona Tanjungpinang Kota')
            ->assertSee('https://maps.google.com/?cid=9999999', false);
    }

    /**
     * Build a valid Kontak CMS update payload from defaults.
     *
     * @return array<string, mixed>
     */
    private function basePayload(string $action): array
    {
        $defaults = LandingContentDefaults::kontak();

        return [
            'action' => $action,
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
    }
}
