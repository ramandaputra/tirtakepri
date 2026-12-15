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
            ->assertSee('Kanal Pembayaran Resmi')
            ->assertSee('Tarif Air Minum per Golongan')
            ->assertSee('Jadwal Pengaliran &amp; Pemeliharaan', false)
            ->assertSee('Alur Pendaftaran Pasang Baru')
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('kontak').'#formulir-kontak', false);
    }
}
