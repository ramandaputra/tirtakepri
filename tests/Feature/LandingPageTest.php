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
            ->assertSee('id="lab"', false)
            ->assertSee('id="berita"', false)
            ->assertSee('id="kontak"', false)
            ->assertSee('Tinggi Muka Air')
            ->assertDontSee('Lab Kualitas Air')
            ->assertSee('Tinggi Muka Air 4 Waduk Utama')
            ->assertSee('Waduk Sei Pulai')
            ->assertSee('Waduk Sei Gesek')
            ->assertSee('Waduk Sei Jago')
            ->assertSee('Waduk Kolong Enam')
            ->assertSee('/images/waduk-sei-pulai.jpg', false)
            ->assertSee('/images/waduk-sei-gesek.jpg', false)
            ->assertSee('/images/waduk-sei-jago.jpg', false)
            ->assertSee('/images/waduk-kolong-enam.jpg', false)
            ->assertSee('id="bill-check-form"', false)
            ->assertSee('id="contact-form"', false)
            ->assertSee('(0771) 21540')
            ->assertSee('layanan@tirtakepri.co.id');
    }
}
