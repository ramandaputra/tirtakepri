<?php

namespace Tests\Feature;

use Tests\TestCase;

class BeritaPageTest extends TestCase
{
    public function test_berita_page_renders_successfully(): void
    {
        $response = $this->get(route('berita'));

        $response->assertOk();
        $response->assertViewIs('berita');
    }

    public function test_berita_page_contains_featured_post_filters_and_articles(): void
    {
        $response = $this->get('/berita');

        $response->assertOk()
            ->assertSee('Berita &amp; Pengumuman Resmi', false)
            ->assertSee('Optimalisasi Cadangan Air Baku Waduk Tadah Hujan Hadapi Musim Kemarau 2027')
            ->assertSee('id="news-search-input"', false)
            ->assertSee('id="news-grid"', false)
            ->assertSee('data-filter="semua"', false)
            ->assertSee('data-filter="pengumuman"', false)
            ->assertSee('data-filter="layanan"', false)
            ->assertSee('Navigasi Halaman Berita')
            ->assertSee('aria-current="page"', false);
    }
}
