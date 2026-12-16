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
            ->assertSee('id="sim-pemakaian" type="number" min="0" step="1" value="0"', false)
            ->assertSee('id="sim-out-total"', false)
            ->assertSee('Nol rupiah')
            ->assertDontSee('Rp 111.400')
            ->assertDontSee('id="sim-hitung-btn"', false)
            ->assertDontSee('id="sim-reset-btn"', false)
            ->assertDontSee('id="pusimpel-simulator-link"', false)
            ->assertDontSee('Buka Simulasi Pusimpel')
            ->assertSee('Jadwal Pengaliran &amp; Pemeliharaan', false)
            ->assertDontSee('Saat ini belum ada gangguan maupun jadwal giliran air. Seluruh wilayah layanan mengalir normal.')
            ->assertSee('Wilayah Tanjungpinang')
            ->assertDontSee('>Gangguan</span>', false)
            ->assertDontSee('>Normal</span>', false)
            ->assertDontSee('>Bergilir</span>', false)
            ->assertDontSee('>Pemeliharaan</span>', false)
            ->assertSee('produksi IPA PCM tidak optimal')
            ->assertSee('data-advisory-toggle', false)
            ->assertSee('Lihat Detail (17 Wilayah Terdampak)')
            ->assertSee('data-advisory-panel', false)
            ->assertSee('Wilayah Terdampak')
            ->assertSee('17 wilayah')
            ->assertSee('Jl. Handjoyo Putro')
            ->assertSee('Perumnas Sei Jang')
            ->assertSee('Wilayah Tanjung Uban')
            ->assertSee('Wilayah Kijang')
            ->assertDontSee('Jl. DI Panjaitan Km. 9')
            ->assertSee('Alur Pendaftaran Pasang Baru')
            ->assertSee('data-pasang-baru-trigger', false)
            ->assertSee('id="pasang-baru-modal"', false)
            ->assertSee('Mohon maaf, saat ini ajukan pasang baru belum tersedia secara online, harap mendatangi Kantor Pusat Perumda Air Minum Tirta Kepri di Jl. M.T. Haryono Km. 3 Tanjungpinang, atau unit cabang terdekat.')
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('kontak').'#formulir-kontak', false);
    }
}
