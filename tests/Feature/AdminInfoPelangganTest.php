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
            ->assertSee('Rp 1.850')
            ->assertSee('Tanjungpinang Timur')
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
        $payload['tarif'][0]['tier_1'] = 'Rp 2.000';

        $response = $this->actingAs($admin)->put(route('admin.info-pelanggan.update'), $payload);

        $response->assertRedirect(route('admin.info-pelanggan.edit'));
        $response->assertSessionHas('status', 'Draf perubahan Info Pelanggan tersimpan.');

        $this->actingAs($admin)->get(route('admin.info-pelanggan.edit'))
            ->assertOk()
            ->assertSee('Januari 2027')
            ->assertSee('Rp 2.000')
            ->assertSee('Draf Tersimpan');

        $this->get(route('info-pelanggan'))
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('Rp 1.850')
            ->assertDontSee('Januari 2027');
    }

    public function test_admin_can_publish_updates_to_public_info_pelanggan(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['cek_tagihan']['periode'] = 'Februari 2027';
        $payload['cek_tagihan']['batas_bayar'] = 'Tanggal 1 – 25 setiap bulan';
        $payload['cek_tagihan']['contoh_id'] = '0208-009911';
        $payload['kanal_pembayaran'][1] = 'QRIS Dinamis dan Dompet Digital Mitra Resmi Tirta Kepri';
        $payload['tarif'][1]['tier_2'] = 'Rp 3.850';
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
            ->assertSee('QRIS Dinamis dan Dompet Digital Mitra Resmi Tirta Kepri')
            ->assertSee('Rp 3.850')
            ->assertSee('Bergilir')
            ->assertSee('Pengaliran bergilir zona Timur setiap pukul 06.00 – 18.00 WIB.')
            ->assertSee('Instalasi meter air diselesaikan maksimal 5 hari kerja setelah pembayaran.');
    }

    public function test_admin_info_pelanggan_validates_required_and_enum_fields(): void
    {
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['cek_tagihan']['periode'] = '';
        $payload['tarif'][0]['tier_1'] = '';
        $payload['jadwal_pengaliran'][0]['status'] = 'StatusTidakValid';

        $response = $this->actingAs($admin)
            ->from(route('admin.info-pelanggan.edit'))
            ->put(route('admin.info-pelanggan.update'), $payload);

        $response->assertRedirect(route('admin.info-pelanggan.edit'));
        $response->assertSessionHasErrors([
            'cek_tagihan.periode',
            'tarif.0.tier_1',
            'jadwal_pengaliran.0.status',
        ]);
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
            'tarif' => array_map(
                fn (array $row): array => [
                    'tier_1' => $row['tier_1'],
                    'tier_2' => $row['tier_2'],
                    'tier_3' => $row['tier_3'],
                ],
                $defaults['tarif'],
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
