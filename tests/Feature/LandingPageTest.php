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
            ->assertSee('/images/SEI PULAI.png', false)
            ->assertSee('/images/SEI GESEK.png', false)
            ->assertSee('/images/SEI JAGO.png', false)
            ->assertSee('/images/Kolong Enam.png', false)
            ->assertSee('/images/herobg.png', false)
            ->assertSee('id="bill-check-form"', false)
            ->assertSee('https://pusimpel.com/cek_tagihan/', false)
            ->assertSee('Sistem Pasca Bayar:')
            ->assertSee('1 bulan sebelumnya')
            ->assertSee('id="contact-form"', false)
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
