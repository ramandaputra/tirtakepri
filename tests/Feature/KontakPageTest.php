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
            ->assertSee('Call Center 24 Jam')
            ->assertSee('WhatsApp Pengaduan')
            ->assertSee('id="contact-page-form"', false)
            ->assertSee('id="contact-page-feedback"', false)
            ->assertSee('Kantor Cabang &amp; Loket Resmi', false)
            ->assertSee('Kantor Cabang Kijang')
            ->assertSee('Kantor Cabang Tanjung Uban')
            ->assertSee('aria-current="page"', false);
    }
}
