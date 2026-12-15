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
            ->assertSee('Percepatan Perbaikan Waduk Sei Jago Demi Ketahanan Air Bintan Utara')
            ->assertSee('/images/berita/percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara.jpg', false)
            ->assertSee('id="news-search-input"', false)
            ->assertSee('id="news-grid"', false)
            ->assertSee('data-filter="semua"', false)
            ->assertSee('data-filter="pengumuman"', false)
            ->assertSee('data-filter="layanan"', false)
            ->assertSee('Navigasi Halaman Berita')
            ->assertSee('page=5', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_berita_page_supports_pagination_and_category_search_filtering(): void
    {
        $this->get('/berita?page=5')
            ->assertOk()
            ->assertSee('DWP Perumda Air Minum Tirta Kepri Bagi-bagi Sembako')
            ->assertDontSee('Percepatan Perbaikan Waduk Sei Jago Demi Ketahanan Air Bintan Utara');

        $this->get('/berita?kategori=layanan')
            ->assertOk()
            ->assertSee('Tirta Kepri Resmi Beroperasi 24 Jam Nonstop Untuk Pelanggan');

        $this->get('/berita?q=World+Water+Forum')
            ->assertOk()
            ->assertSee('MoU Antara Tirta Kepri dan WI.PLAT Korea Selatan di World Water Forum ke-10');
    }
}
