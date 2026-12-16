<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProfilPageTest extends TestCase
{
    public function test_profil_page_renders_successfully(): void
    {
        $response = $this->get(route('profil'));

        $response->assertOk();
        $response->assertViewIs('profil');
    }

    public function test_profil_page_contains_all_sections_and_shared_navigation(): void
    {
        $response = $this->get('/profil');

        $response->assertOk()
            ->assertSee('Profil Perumda Air Minum Tirta Kepri')
            ->assertSee('Visi &amp; Misi Perusahaan', false)
            ->assertSee('Menjadi Salah Satu Perusahaan Umum Daerah Air Minum Unggulan Di Provinsi Kepulauan Riau.')
            ->assertSee('Memberikan pelayanan air minum kepada masyarakat dengan kuantitas, kontinuitas dan kualitas yang memenuhi persyaratan.')
            ->assertSee('Melaksanakan seluruh aktifitas perusahaan yang berwawasan lingkungan.')
            ->assertSee('Direksi &amp; Bidang Operasional', false)
            ->assertSee('Umum')
            ->assertSee('Produksi')
            ->assertSee('Teknik')
            ->assertSee('Hubungan Pelanggan')
            ->assertSee('Keuangan')
            ->assertSee('Pusat Informasi dan Pelaporan')
            ->assertSee('Unit Produksi &amp; Wilayah Layanan', false)
            ->assertSee('1971')
            ->assertSee('23.032')
            ->assertSee('3 Wilayah')
            ->assertSee('Wilayah Layanan')
            ->assertDontSee('42.500+')
            ->assertDontSee('450 L/dt')
            ->assertSee('Ir. H. Abdul Kholik Fajdawani, M. M.')
            ->assertSee('Assalamualaikum Wr. Wb.')
            ->assertSee('Budaya Bersih dan Melayani')
            ->assertSee('/images/kantor.png', false)
            ->assertSee('/images/direktur.png', false)
            ->assertSee('Waduk Sei Pulai')
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('info-pelanggan'), false);
    }
}
