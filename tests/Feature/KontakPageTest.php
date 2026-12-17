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
            ->assertSee('https://maps.google.com/?cid=9360486241988937357', false)
            ->assertSee('https://maps.google.com/?cid=1819219183029372005', false)
            ->assertSee('https://maps.google.com/?cid=5831706820487119074', false)
            ->assertSee('Chat WhatsApp')
            ->assertSee('Sosial Media Kami')
            ->assertDontSee('Website Resmi')
            ->assertSee('bi bi-whatsapp', false)
            ->assertSee('bi bi-envelope-fill', false)
            ->assertSee('bi bi-instagram', false)
            ->assertSee('bi bi-facebook', false)
            ->assertSee('bi bi-twitter-x', false)
            ->assertSee('https://www.instagram.com/tirtakepri', false)
            ->assertSee('https://www.facebook.com/pdamtirtakepri', false)
            ->assertSee('https://x.com/PDAMTirtaKepri', false)
            ->assertSee('Call Center 24 Jam')
            ->assertSee('WhatsApp Pengaduan')
            ->assertSee('08.00 – 15.15 WIB')
            ->assertDontSee('Formulir Daring')
            ->assertDontSee('id="contact-page-form"', false)
            ->assertDontSee('id="contact-page-feedback"', false)
            ->assertSee('Kantor Pusat &amp; Jam Layanan', false)
            ->assertSee('/images/kantor.png', false)
            ->assertSee('Kantor Cabang &amp; Loket Resmi', false)
            ->assertSee('Kantor Cabang Kijang')
            ->assertSee('Kantor Cabang Tanjung Uban')
            ->assertSee('aria-current="page"', false);

        $html = $response->getContent();
        $sosialPos = strpos($html, 'id="sosial-media"');
        $this->assertNotFalse($sosialPos);
        $igPos = strpos($html, 'bi bi-instagram', $sosialPos);
        $fbPos = strpos($html, 'bi bi-facebook', $sosialPos);
        $xPos = strpos($html, 'bi bi-twitter-x', $sosialPos);
        $this->assertNotFalse($igPos);
        $this->assertNotFalse($fbPos);
        $this->assertNotFalse($xPos);
        $this->assertLessThan($fbPos, $igPos);
        $this->assertLessThan($xPos, $fbPos);
    }
}
