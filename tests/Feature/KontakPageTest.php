<?php

namespace Tests\Feature;

use Tests\TestCase;

class KontakPageTest extends TestCase
{
    public function test_kontak_page_renders_successfully(): void
    {
        $response = $this->get(route('kontak'));

        $response->assertOk();
        $response->assertViewIs('kontak');
    }

    public function test_kontak_page_contains_channels_form_and_branches(): void
    {
        $response = $this->get('/kontak');

        $response->assertOk()
            ->assertSee('Hubungi Perumda Air Minum Tirta Kepri')
            ->assertSee('(0771) 21574')
            ->assertSee('+62 812-7018-2886')
            ->assertSee('perumda@tirtakepri.co.id')
            ->assertSee('Jl. MT Haryono No. 87, Tanjungpinang, Kepulauan Riau 29122')
            ->assertSee('https://www.instagram.com/tirtakepri', false)
            ->assertSee('Call Center 24 Jam')
            ->assertSee('WhatsApp Pengaduan')
            ->assertSee('08.00 – 15.15 WIB')
            ->assertDontSee('16.00 WIB')
            ->assertDontSee('16.30 WIB')
            ->assertSee('id="contact-page-form"', false)
            ->assertSee('id="contact-page-feedback"', false)
            ->assertSee('Kantor Cabang &amp; Loket Resmi', false)
            ->assertSee('Kantor Cabang Kijang')
            ->assertSee('Kantor Cabang Tanjung Uban')
            ->assertSee('aria-current="page"', false);
    }
}
