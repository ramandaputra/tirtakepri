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
        $response = $this->get('/berita/percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara');

        $response->assertOk()
            ->assertSee('Percepatan Perbaikan Waduk Sei Jago Demi Ketahanan Air Bintan Utara')
            ->assertSee('Kembali ke Daftar Berita')
            ->assertSee('Dukungan Penuh Manajemen Perumda Air Minum Tirta Kepri')
            ->assertSee('/images/berita/percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara.jpg', false)
            ->assertSee('id="copy-link-btn"', false)
            ->assertSee('id="copy-link-label"', false)
            ->assertSee('Berita Terkait')
            ->assertSee('Butuh Bantuan Layanan?')
            ->assertSee('aria-current="page"', false);
    }
}
