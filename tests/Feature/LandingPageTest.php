<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewIs('landing');
    }

    public function test_landing_page_contains_all_primary_sections_and_controls(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Perusahaan Umum Daerah Air Minum Tirta Kepri')
            ->assertSee('Air Bersih Berkualitas untuk Masyarakat Kepulauan Riau')
            ->assertSeeInOrder([
                'id="beranda"',
                'id="profil"',
                'id="lab"',
                'id="info-pelanggan"',
                'Info Gangguan &amp; Giliran Air',
                'id="berita"',
                'id="mitra"',
                'id="kontak"',
            ], false)
            ->assertSee('id="beranda"', false)
            ->assertSee('id="info-pelanggan"', false)
            ->assertSee('id="profil"', false)
            ->assertSee('Kami memiliki pelanggan aktif di 3 wilayah Pulau Bintan')
            ->assertSee('18.907')
            ->assertSee('Wilayah Tanjungpinang')
            ->assertSee('2.703')
            ->assertSee('Wilayah Tanjung Uban')
            ->assertSee('1.422')
            ->assertSee('Wilayah Kijang')
            ->assertSee('id="lab"', false)
            ->assertSee('id="berita"', false)
            ->assertSee('id="mitra"', false)
            ->assertSee('Mitra Kami')
            ->assertSee('id="mitra-carousel"', false)
            ->assertSee('/images/mitra/mitra-1.png', false)
            ->assertSee('/images/mitra/mitra-2.png', false)
            ->assertSee('/images/mitra/mitra-3.png', false)
            ->assertSee('/images/mitra/mitra-4.png', false)
            ->assertSee('/images/mitra/mitra-5.png', false)
            ->assertSee('/images/mitra/mitra-6.png', false)
            ->assertSee('/images/mitra/mitra-7.png', false)
            ->assertSee('/images/mitra/mitra-8.png', false)
            ->assertSee('id="kontak"', false)
            ->assertSee('Tinggi Muka Air')
            ->assertDontSee('Lab Kualitas Air')
            ->assertDontSee('Pantau Status Waduk')
            ->assertSee('Tinggi Muka Air 4 Waduk Utama')
            ->assertSee('Waduk Sei Pulai')
            ->assertSee('2.50 m')
            ->assertDontSee('+2.50 m')
            ->assertDontSee('2,50 m')
            ->assertSee('Waduk Sei Gesek')
            ->assertSee('Waduk Sei Jago')
            ->assertSee('Waduk Kolong Enam')
            ->assertDontSee('Tanjungpinang - Bintan')
            ->assertDontSee('Kijang, Bintan Timur')
            ->assertDontSee('Foto Waduk Sei Pulai di')
            ->assertSee('/images/SEI PULAI.png', false)
            ->assertSee('/images/SEI GESEK.png', false)
            ->assertSee('/images/SEI JAGO.png', false)
            ->assertSee('/images/Kolong Enam.png', false)
            ->assertSee('/images/herobg.png', false)
            ->assertSee('id="bill-check-form"', false)
            ->assertDontSee('Sumber:')
            ->assertDontSee('https://pusimpel.com/cek_tagihan/', false)
            ->assertSee('Sistem Pasca Bayar:')
            ->assertSee('1 bulan sebelumnya')
            ->assertSee('Info Gangguan &amp; Giliran Air', false)
            ->assertDontSee('<span class="font-body text-label-sm">Normal</span>', false)
            ->assertDontSee('<span class="font-body text-label-sm text-light-secondary">Normal</span>', false)
            ->assertDontSee('<span class="font-body text-label-sm text-light-error">Gangguan</span>', false)
            ->assertDontSee('<span class="font-body text-label-sm text-light-tertiary">Pemeliharaan</span>', false)
            ->assertDontSee('<span class="font-body text-label-sm">Terkini</span>', false)
            ->assertDontSee('Saat ini belum ada gangguan maupun jadwal giliran air di seluruh wilayah layanan.')
            ->assertSee('Wilayah Tanjungpinang')
            ->assertSee('Wilayah Tanjung Uban')
            ->assertSee('Wilayah Kijang')
            ->assertSee('produksi IPA PCM tidak optimal')
            ->assertSee('data-advisory-toggle', false)
            ->assertSee('id="advisory-detail-modal"', false)
            ->assertSee('Lihat Detail (17 Wilayah Terdampak)')
            ->assertSee('data-advisory-panel', false)
            ->assertSee('Wilayah Terdampak')
            ->assertSee('17 wilayah')
            ->assertSee('Jl. Handjoyo Putro')
            ->assertSee('Jl. DI Panjaitan, Gg. Putri Balkis 1, 2, 3, dan 4')
            ->assertSee('Perumnas Sei Jang')
            ->assertDontSee('Jl. DI Panjaitan Km. 9')
            ->assertDontSee('id="contact-form"', false)
            ->assertDontSee('Kirim Laporan')
            ->assertSee('data-pasang-baru-trigger', false)
            ->assertSee('id="pasang-baru-modal"', false)
            ->assertSee('data-modal-panel', false)
            ->assertSee('Mohon maaf, saat ini ajukan pasang baru belum tersedia secara online, harap mendatangi Kantor Pusat Perumda Air Minum Tirta Kepri di Jl. M.T. Haryono Km. 3 Tanjungpinang, atau unit cabang terdekat.')
            ->assertSee('(0771) 21574')
            ->assertSee('+62 812-7018-2886')
            ->assertSee('perumda@tirtakepri.co.id')
            ->assertSee('Jl. MT Haryono No. 87');
    }

    public function test_public_pages_include_entrance_reveal_and_countup_attributes(): void
    {
        $publicRoutes = [
            '/',
            '/profil',
            '/info-pelanggan',
            '/berita',
            '/berita/percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara',
            '/kontak',
        ];

        foreach ($publicRoutes as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('/images/favicon.png', false)
                ->assertSee('/images/logo.png', false)
                ->assertSee('Simulasi Tagihan')
                ->assertSee('https://pusimpel.com/tarif/', false)
                ->assertSee('Layanan Kantor: Senin–Jumat, 08.00–15.15 WIB')
                ->assertDontSee('08.00–16.00 WIB')
                ->assertSee('reveal-init', false)
                ->assertSee('data-reveal="', false);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('data-countup', false);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('data-countup', false);
    }
}
