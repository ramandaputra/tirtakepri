<?php

namespace Tests\Feature;

use Tests\TestCase;

class BeritaDetailPageTest extends TestCase
{
    public function test_berita_detail_page_renders_successfully(): void
    {
        $response = $this->get(route('berita.detail'));

        $response->assertOk();
        $response->assertViewIs('berita-detail');
    }

    public function test_berita_detail_page_contains_article_share_and_sidebar_sections(): void
    {
        $response = $this->get('/berita/optimalisasi-cadangan-air-baku-waduk-tadah-hujan');

        $response->assertOk()
            ->assertSee('Optimalisasi Cadangan Air Baku Waduk Tadah Hujan Hadapi Musim Kemarau 2027')
            ->assertSee('Kembali ke Daftar Berita')
            ->assertSee('Fokus Pekerjaan Lapangan &amp; Imbauan Pelanggan', false)
            ->assertSee('id="copy-link-btn"', false)
            ->assertSee('id="copy-link-label"', false)
            ->assertSee('Berita Terkait')
            ->assertSee('Butuh Bantuan Layanan?')
            ->assertSee('aria-current="page"', false);
    }
}
