<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LandingContentDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInfoPelangganTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_info_pelanggan_editor(): void
    {
        $this->get(route('admin.info-pelanggan.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.info-pelanggan.update'), $this->basePayload('publish'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_info_pelanggan_editor_renders_with_default_content(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.info-pelanggan.edit'));

        $response->assertOk()
            ->assertViewIs('admin.edit-info-pelanggan')
            ->assertSee('Edit Halaman Info Pelanggan')
            ->assertSee('Desember 2026')
            ->assertSee('Rp 2.000')
            ->assertSee('Rp 17.000')
            ->assertSee('Sticker barcode')
            ->assertSee('Wilayah Tanjungpinang')
            ->assertSee(route('admin.beranda.edit'), false)
            ->assertSee(route('admin.profil.edit'), false)
            ->assertSee('Simpan &amp; Terbitkan Info Pelanggan', false)
            ->assertSee('Keluar');
    }

    public function test_admin_can_save_draft_without_modifying_public_info_pelanggan(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('draft');
        $payload['cek_tagihan']['periode'] = 'Januari 2027';
        $payload['tarif'][0]['tier_1'] = 'Rp 2.150';

        $response = $this->actingAs($admin)->put(route('admin.info-pelanggan.update'), $payload);

        $response->assertRedirect(route('admin.info-pelanggan.edit'));
        $response->assertSessionHas('status', 'Draf perubahan Info Pelanggan tersimpan.');

        $this->actingAs($admin)->get(route('admin.info-pelanggan.edit'))
            ->assertOk()
            ->assertSee('Januari 2027')
            ->assertSee('Rp 2.150')
            ->assertSee('Draf Tersimpan');

        $this->get(route('info-pelanggan'))
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('Rp 2.000')
            ->assertDontSee('Januari 2027')
            ->assertDontSee('Rp 2.150');
    }

    public function test_admin_can_publish_updates_to_public_info_pelanggan(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['cek_tagihan']['periode'] = 'Februari 2027';
        $payload['cek_tagihan']['batas_bayar'] = 'Tanggal 1 – 25 setiap bulan';
        $payload['cek_tagihan']['contoh_id'] = '0208-009911';
        $payload['kanal_pembayaran'][3] = 'Loket POSPay Kantor Pos Indonesia';
        $payload['pembayaran_online'][0] = 'Shopee & ShopeePay';
        $payload['tarif'][5]['tier_4'] = 'Rp 8.500';
        $payload['beban_tetap'][1]['biaya'] = 'Rp 22.000';
        $payload['biaya_administrasi'][0]['biaya'] = 'Rp 11.000';
        $payload['denda_keterlambatan'][0]['denda_1_bulan'] = 'Rp 12.000';
        $payload['jadwal_pengaliran'][0]['status'] = 'Bergilir';
        $payload['jadwal_pengaliran'][0]['keterangan'] = 'Pengaliran bergilir zona Timur setiap pukul 06.00 – 18.00 WIB.';
        $payload['pasang_baru'][3] = 'Instalasi meter air diselesaikan maksimal 5 hari kerja setelah pembayaran.';

        $response = $this->actingAs($admin)->put(route('admin.info-pelanggan.update'), $payload);

        $response->assertRedirect(route('admin.info-pelanggan.edit'));
        $response->assertSessionHas('status', 'Konten halaman Info Pelanggan berhasil diterbitkan ke situs publik.');

        $this->get(route('info-pelanggan'))
            ->assertOk()
            ->assertSee('Februari 2027')
            ->assertSee('Tanggal 1 – 25 setiap bulan')
            ->assertSee('0208-009911')
            ->assertSee('Loket POSPay Kantor Pos Indonesia')
            ->assertSee('Shopee &amp; ShopeePay', false)
            ->assertSee('Rp 8.500')
            ->assertSee('Rp 22.000')
            ->assertSee('Rp 11.000')
            ->assertSee('Rp 12.000')
            ->assertDontSee('>Bergilir</span>', false)
            ->assertSee('Pengaliran bergilir zona Timur setiap pukul 06.00 – 18.00 WIB.')
            ->assertSee('Instalasi meter air diselesaikan maksimal 5 hari kerja setelah pembayaran.');
    }

    public function test_admin_info_pelanggan_validates_required_and_enum_fields(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['cek_tagihan']['periode'] = '';
        $payload['pembayaran_online'][0] = '';
        $payload['tarif'][0]['tier_1'] = '';
        $payload['tarif'][0]['tier_4'] = '';
        $payload['beban_tetap'][0]['biaya'] = '';
        $payload['biaya_administrasi'][0]['biaya'] = '';
        $payload['denda_keterlambatan'][0]['denda_1_bulan'] = '';
        $payload['jadwal_pengaliran'][0]['status'] = 'StatusTidakValid';

        $response = $this->actingAs($admin)
            ->from(route('admin.info-pelanggan.edit'))
            ->put(route('admin.info-pelanggan.update'), $payload);

        $response->assertRedirect(route('admin.info-pelanggan.edit'));
        $response->assertSessionHasErrors([
            'cek_tagihan.periode',
            'pembayaran_online.0',
            'tarif.0.tier_1',
            'tarif.0.tier_4',
            'beban_tetap.0.biaya',
            'biaya_administrasi.0.biaya',
            'denda_keterlambatan.0.denda_1_bulan',
            'jadwal_pengaliran.0.status',
        ]);
    }

    public function test_admin_can_save_draft_and_publish_banner_section_headers_wilayah_and_pasang_baru_steps(): void
    {
        $admin = User::factory()->create();

        $draftPayload = $this->basePayload('draft');
        $draftPayload['banner'] = [
            'breadcrumb' => 'Draf Layanan',
            'judul' => 'Draf Judul Info Pelanggan',
            'deskripsi' => 'Draf pengantar halaman layanan pelanggan.',
        ];
        $draftPayload['tarif_section'] = [
            'badge' => 'Draf Tarif',
            'judul' => 'Draf Tabel Tarif Air',
            'deskripsi' => 'Draf keterangan tarif progresif.',
        ];
        $draftPayload['jadwal_section'] = [
            'badge' => 'Draf Jadwal',
            'judul' => 'Draf Jadwal Pengaliran Wilayah',
        ];
        $draftPayload['pasang_baru_section'] = [
            'badge' => 'Draf Pasang Baru',
            'judul' => 'Draf Alur Sambungan Baru',
            'cta_label' => 'Draf Tombol Daftar',
        ];
        $draftPayload['jadwal_pengaliran'][1]['wilayah'] = 'Zona Bintan Timur Draf';
        $draftPayload['jadwal_pengaliran'][1]['diperbarui'] = '20 Des 2026';
        $draftPayload['pasang_baru'] = array_map(
            fn (int $i): array => [
                'tahap' => "Langkah {$i}",
                'judul' => "Judul Langkah {$i} Draf",
                'deskripsi' => "Uraian langkah {$i} draf pasang baru.",
            ],
            range(1, 4),
        );

        $this->actingAs($admin)->put(route('admin.info-pelanggan.update'), $draftPayload)
            ->assertRedirect(route('admin.info-pelanggan.edit'))
            ->assertSessionHas('status', 'Draf perubahan Info Pelanggan tersimpan.');

        $this->get(route('info-pelanggan'))
            ->assertOk()
            ->assertDontSee('Draf Judul Info Pelanggan')
            ->assertDontSee('Zona Bintan Timur Draf');

        $this->actingAs($admin)->get(route('admin.info-pelanggan.edit'))
            ->assertOk()
            ->assertSee('Draf Judul Info Pelanggan')
            ->assertSee('Zona Bintan Timur Draf')
            ->assertSee('Judul Langkah 1 Draf');

        $publishPayload = $draftPayload;
        $publishPayload['action'] = 'publish';
        $publishPayload['banner'] = [
            'breadcrumb' => 'Pelayanan Pelanggan',
            'judul' => 'Portal Informasi & Tarif Pelanggan',
            'deskripsi' => 'Panduan lengkap tagihan, tarif, dan jadwal distribusi Tirta Kepri.',
        ];
        $publishPayload['tarif_section'] = [
            'badge' => 'Struktur Tarif',
            'judul' => 'Daftar Tarif Resmi Tahun Berlaku',
            'deskripsi' => 'Rincian biaya pemakaian per meter kubik dan ketentuan denda.',
        ];
        $publishPayload['jadwal_section'] = [
            'badge' => 'Pembaruan Aliran',
            'judul' => 'Status Distribusi Setiap Wilayah',
        ];
        $publishPayload['pasang_baru_section'] = [
            'badge' => 'Registrasi Sambungan',
            'judul' => 'Tahapan Permohonan Sambungan Baru',
            'cta_label' => 'Info Pendaftaran Baru',
        ];
        $publishPayload['jadwal_pengaliran'][1]['wilayah'] = 'Wilayah Bintan Utara Terpadu';
        $publishPayload['jadwal_pengaliran'][1]['diperbarui'] = '22 Des 2026';
        $publishPayload['pasang_baru'][0] = [
            'tahap' => 'Tahap 01',
            'judul' => 'Lengkapi Persyaratan',
            'deskripsi' => 'Bawa dokumen identitas dan surat kepemilikan ke kantor cabang.',
        ];

        $this->actingAs($admin)->put(route('admin.info-pelanggan.update'), $publishPayload)
            ->assertRedirect(route('admin.info-pelanggan.edit'));

        $this->get(route('info-pelanggan'))
            ->assertOk()
            ->assertSee('Pelayanan Pelanggan')
            ->assertSee('Portal Informasi &amp; Tarif Pelanggan', false)
            ->assertSee('Panduan lengkap tagihan, tarif, dan jadwal distribusi Tirta Kepri.')
            ->assertSee('Struktur Tarif')
            ->assertSee('Daftar Tarif Resmi Tahun Berlaku')
            ->assertSee('Pembaruan Aliran')
            ->assertSee('Status Distribusi Setiap Wilayah')
            ->assertSee('Wilayah Bintan Utara Terpadu')
            ->assertSee('Diperbarui: 22 Des 2026')
            ->assertSee('Registrasi Sambungan')
            ->assertSee('Tahapan Permohonan Sambungan Baru')
            ->assertSee('Info Pendaftaran Baru')
            ->assertSee('Tahap 01')
            ->assertSee('Lengkapi Persyaratan')
            ->assertSee('Bawa dokumen identitas dan surat kepemilikan ke kantor cabang.');
    }

    /**
     * Build a valid Info Pelanggan CMS update payload from defaults.
     *
     * @return array<string, mixed>
     */
    private function basePayload(string $action): array
    {
        $defaults = LandingContentDefaults::infoPelanggan();

        return [
            'action' => $action,
            'cek_tagihan' => $defaults['cek_tagihan'],
            'kanal_pembayaran' => array_map(
                fn (array $kanal): string => $kanal['detail'],
                $defaults['kanal_pembayaran'],
            ),
            'pembayaran_online' => $defaults['pembayaran_online'],
            'tarif' => array_map(
                fn (array $row): array => [
                    'tier_1' => $row['tier_1'],
                    'tier_2' => $row['tier_2'],
                    'tier_3' => $row['tier_3'],
                    'tier_4' => $row['tier_4'],
                ],
                $defaults['tarif'],
            ),
            'beban_tetap' => array_map(
                fn (array $item): array => [
                    'biaya' => $item['biaya'],
                ],
                $defaults['beban_tetap'],
            ),
            'biaya_administrasi' => array_map(
                fn (array $item): array => [
                    'biaya' => $item['biaya'],
                ],
                $defaults['biaya_administrasi'],
            ),
            'denda_keterlambatan' => array_map(
                fn (array $item): array => [
                    'denda_1_bulan' => $item['denda_1_bulan'],
                    'denda_2_bulan' => $item['denda_2_bulan'],
                ],
                $defaults['denda_keterlambatan'],
            ),
            'jadwal_pengaliran' => array_map(
                fn (array $item): array => [
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'],
                ],
                $defaults['jadwal_pengaliran'],
            ),
            'pasang_baru' => array_map(
                fn (array $step): string => $step['deskripsi'],
                $defaults['pasang_baru'],
            ),
        ];
    }
}
