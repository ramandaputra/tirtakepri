<?php

namespace Tests\Feature;

use Tests\TestCase;

class InfoPelangganPageTest extends TestCase
{
    public function test_info_pelanggan_page_renders_successfully(): void
    {
        $response = $this->get(route('info-pelanggan'));

        $response->assertOk();
        $response->assertViewIs('info-pelanggan');
    }

    public function test_info_pelanggan_page_contains_all_sections_and_controls(): void
    {
        $response = $this->get('/info-pelanggan');

        $response->assertOk()
            ->assertSee('Pusat Informasi &amp; Layanan Pelanggan', false)
            ->assertSee('id="cek-tagihan"', false)
            ->assertSee('id="bill-check-form"', false)
            ->assertSee('https://pusimpel.com/cek_tagihan/', false)
            ->assertSee('Sistem Pasca Bayar:')
            ->assertSee('1 bulan sebelumnya')
            ->assertSee('Loket-Loket Pembayaran')
            ->assertSee('Loket Kantor Pusat Jl. MT Haryono No.87 Tanjungpinang')
            ->assertSee('Loket Kantor Cabang Jl. Bhakti Praja Nomor 69 Tanjung Uban')
            ->assertSee('Loket Kantor Cabang Jl. Kolong Enam Kijang')
            ->assertSee('Loket POSPay (PT. Pos Indonesia)')
            ->assertSee('Loket Griya Bayar (PT. MKM)')
            ->assertSee('Teller Bank Riau Kepri')
            ->assertSee('Indomaret')
            ->assertSee('Pembayaran Online')
            ->assertSee('Shopee')
            ->assertSee('Tokopedia')
            ->assertSee('Bukalapak')
            ->assertSee('Lazada')
            ->assertSee('Blibli')
            ->assertSee('Dana')
            ->assertSee('Gojek')
            ->assertSee('LinkAja')
            ->assertSee('Kredivo')
            ->assertSee('Sepulsa')
            ->assertSee('FASTPay')
            ->assertSee('Tarif Air Minum per Golongan')
            ->assertSee('Kelompok I')
            ->assertSee('Hidran Umum / Kran Umum')
            ->assertSee('Kelompok MBR')
            ->assertSee('Rumah Tangga I')
            ->assertSee('Niaga Besar')
            ->assertSee('Pelabuhan Darat, Laut, Udara, Sungai')
            ->assertSee('Rp 2.000')
            ->assertSee('Rp 21.500')
            ->assertSee('Biaya Administrasi')
            ->assertSee('Sticker barcode')
            ->assertSee('Rp 300.000')
            ->assertSee('Beban Tetap')
            ->assertSee('Denda Keterlambatan Pembayaran Tagihan Air')
            ->assertSee('Rp 70.000')
            ->assertSee('Simulasi Tarif Air 2025')
            ->assertSee('id="tariff-simulator-form"', false)
            ->assertDontSee('id="sim-hitung-btn"', false)
            ->assertDontSee('id="sim-reset-btn"', false)
            ->assertDontSee('id="pusimpel-simulator-link"', false)
            ->assertDontSee('Buka Simulasi Pusimpel')
            ->assertSee('Jadwal Pengaliran &amp; Pemeliharaan', false)
            ->assertSee('Alur Pendaftaran Pasang Baru')
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('kontak').'#formulir-kontak', false);
    }
}
