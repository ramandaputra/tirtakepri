<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Support\ArticleDefaults;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBeritaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_berita_crud_endpoints(): void
    {
        $article = Article::factory()->create();

        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->put(route('admin.berita.banner.update'), [
            'action' => 'publish',
            'banner' => [
                'breadcrumb' => 'Berita',
                'judul' => 'Judul',
                'deskripsi' => 'Deskripsi',
            ],
        ])->assertRedirect(route('login'));
        $this->get(route('admin.berita.create'))->assertRedirect(route('login'));
        $this->post(route('admin.berita.store'), $this->basePayload('publish'))->assertRedirect(route('login'));
        $this->get(route('admin.berita.edit', $article))->assertRedirect(route('login'));
        $this->put(route('admin.berita.update', $article), $this->basePayload('publish'))->assertRedirect(route('login'));
        $this->delete(route('admin.berita.destroy', $article))->assertRedirect(route('login'));
    }

    public function test_admin_berita_index_lists_seeded_articles_with_create_edit_and_delete_controls(): void
    {
        $this->seed(ArticleSeeder::class);
        $admin = User::factory()->create();
        $featured = Article::query()->where('slug', 'percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.berita.index'));

        $response->assertOk()
            ->assertViewIs('admin.berita.index')
            ->assertSee('Daftar Artikel Berita &amp; Pengumuman', false)
            ->assertSee('Percepatan Perbaikan Waduk Sei Jago Demi Ketahanan Air Bintan Utara')
            ->assertSee(route('admin.berita.create'), false)
            ->assertSee(route('admin.berita.edit', $featured), false)
            ->assertSee(route('admin.berita.destroy', $featured), false)
            ->assertSee('Semua (42)')
            ->assertSee('Terbit (42)');
    }

    public function test_admin_can_create_draft_and_publish_new_article_with_image_upload(): void
    {
        Storage::fake('public');
        $this->seed(ArticleSeeder::class);
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.berita.create'))
            ->assertOk()
            ->assertViewIs('admin.edit-berita')
            ->assertSee('Tulis Berita Baru')
            ->assertSee('Terbitkan Berita');

        $draftPayload = $this->basePayload('draft');
        $draftPayload['judul'] = 'Artikel Draf Infrastruktur Air Kepri';
        $draftPayload['slug'] = 'artikel-draf-infrastruktur';
        $draftPayload['ringkasan'] = 'Ringkasan draf yang belum boleh tampil publik.';

        $this->actingAs($admin)->post(route('admin.berita.store'), $draftPayload)
            ->assertRedirect()
            ->assertSessionHas('status', 'Artikel berita baru disimpan sebagai draf.');

        $draft = Article::query()->where('slug', 'artikel-draf-infrastruktur')->firstOrFail();
        $this->assertSame('Draft', $draft->status);

        $this->get(route('berita'))
            ->assertOk()
            ->assertDontSee('Artikel Draf Infrastruktur Air Kepri');
        $this->get(route('berita.show', ['slug' => $draft->slug]))->assertNotFound();

        $publishPayload = $this->basePayload('publish');
        $publishPayload['judul'] = 'Peresmian IPA Baru Kabupaten Bintan Tahun 2027';
        $publishPayload['slug'] = 'peresmian-ipa-baru-bintan-2027';
        $publishPayload['isi'] = "BINTAN — Perumda Tirta Kepri meresmikan IPA baru berkapasitas 120 liter per detik.\n\nFasilitas ini memperkuat suplai air bersih di Bintan Timur.";
        $publishPayload['ringkasan'] = 'IPA baru Bintan berkapasitas 120 liter per detik resmi beroperasi melayani pelanggan.';
        $publishPayload['kategori'] = ['Berita Utama (Featured)', 'Layanan Pelanggan'];
        $publishPayload['is_featured'] = '1';

        $sampleImage = file_get_contents(public_path('images/Kolong Enam.png'));
        $this->assertNotFalse($sampleImage);
        $publishPayload['featured_image'] = UploadedFile::fake()->createWithContent('ipa-bintan.png', $sampleImage);

        $this->actingAs($admin)->post(route('admin.berita.store'), $publishPayload)
            ->assertRedirect()
            ->assertSessionHas('status', 'Artikel berita baru berhasil dibuat dan diterbitkan.');

        $published = Article::query()->where('slug', 'peresmian-ipa-baru-bintan-2027')->firstOrFail();
        $this->assertSame('Terbit', $published->status);
        $this->assertTrue($published->is_featured);

        $storedFiles = Storage::disk('public')->files('berita');
        $this->assertCount(1, $storedFiles);
        $storedPath = '/storage/'.$storedFiles[0];

        $this->get(route('berita'))
            ->assertOk()
            ->assertSee('Peresmian IPA Baru Kabupaten Bintan Tahun 2027')
            ->assertSee($storedPath, false);

        $this->get(route('berita.show', ['slug' => $published->slug]))
            ->assertOk()
            ->assertSee('Peresmian IPA Baru Kabupaten Bintan Tahun 2027')
            ->assertSee('Fasilitas ini memperkuat suplai air bersih di Bintan Timur.')
            ->assertSee($storedPath, false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Peresmian IPA Baru Kabupaten Bintan Tahun 2027');
    }

    public function test_admin_can_edit_and_delete_existing_article(): void
    {
        $this->seed(ArticleSeeder::class);
        $admin = User::factory()->create();
        $target = Article::query()->where('slug', 'penyesuaian-klasifikasi-dan-tarif-air-minum-per-februari-2026')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.berita.edit', $target))
            ->assertOk()
            ->assertSee('Edit Artikel Berita')
            ->assertSee($target->title)
            ->assertSee('Hapus Berita Ini');

        $updatePayload = $this->basePayload('publish');
        $updatePayload['judul'] = 'Optimalisasi Tekanan Pipa Distribusi Zona Timur Diperluas';
        $updatePayload['ringkasan'] = 'Perluasan pengatur tekanan pipa selesai di kawasan Timur.';
        $updatePayload['kategori'] = ['Pengumuman Gangguan'];

        $this->actingAs($admin)->put(route('admin.berita.update', $target), $updatePayload)
            ->assertRedirect(route('admin.berita.edit', $target))
            ->assertSessionHas('status', 'Artikel berita berhasil diperbarui dan dipublikasikan ke halaman Berita.');

        $this->get(route('berita'))
            ->assertOk()
            ->assertSee('Optimalisasi Tekanan Pipa Distribusi Zona Timur Diperluas');

        $this->actingAs($admin)->delete(route('admin.berita.destroy', $target))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('articles', ['id' => $target->id]);

        $this->get(route('berita'))
            ->assertOk()
            ->assertDontSee('Optimalisasi Tekanan Pipa Distribusi Zona Timur Diperluas');

        $this->get(route('berita.show', ['slug' => $target->slug]))->assertNotFound();
    }

    public function test_admin_berita_validates_required_and_enum_fields(): void
    {
        $article = Article::factory()->create();
        $admin = User::factory()->create();
        $payload = $this->basePayload('publish');
        $payload['judul'] = '';
        $payload['isi'] = '';
        $payload['status_artikel'] = 'Arsip';
        $payload['kategori'] = ['KategoriTidakValid'];

        $response = $this->actingAs($admin)
            ->from(route('admin.berita.edit', $article))
            ->put(route('admin.berita.update', $article), $payload);

        $response->assertRedirect(route('admin.berita.edit', $article));
        $response->assertSessionHasErrors([
            'judul',
            'isi',
            'status_artikel',
            'kategori.0',
        ]);
    }

    public function test_admin_can_save_draft_and_publish_berita_page_banner(): void
    {
        $admin = User::factory()->create();

        $draftResponse = $this->actingAs($admin)->put(route('admin.berita.banner.update'), [
            'action' => 'draft',
            'banner' => [
                'breadcrumb' => 'Arsip Warta',
                'judul' => 'Draf Judul Banner Berita Baru',
                'deskripsi' => 'Draf deskripsi banner berita yang belum diterbitkan.',
            ],
        ]);

        $draftResponse->assertRedirect(route('admin.berita.index'));
        $draftResponse->assertSessionHas('status', 'Draf perubahan banner Berita tersimpan.');

        $this->get(route('berita'))
            ->assertOk()
            ->assertDontSee('Draf Judul Banner Berita Baru');

        $this->actingAs($admin)->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Draf Judul Banner Berita Baru');

        $publishResponse = $this->actingAs($admin)->put(route('admin.berita.banner.update'), [
            'action' => 'publish',
            'banner' => [
                'breadcrumb' => 'Warta Tirta',
                'judul' => 'Kabar & Informasi Resmi Tirta Kepri',
                'deskripsi' => 'Laporan resmi kegiatan operasional dan pengumuman pelayanan air minum.',
            ],
        ]);

        $publishResponse->assertRedirect(route('admin.berita.index'));
        $publishResponse->assertSessionHas('status', 'Banner halaman Berita berhasil diterbitkan ke situs publik.');

        $this->get(route('berita'))
            ->assertOk()
            ->assertSee('Warta Tirta')
            ->assertSee('Kabar &amp; Informasi Resmi Tirta Kepri', false)
            ->assertSee('Laporan resmi kegiatan operasional dan pengumuman pelayanan air minum.');
    }

    public function test_admin_berita_renders_legacy_markdown_and_wysiwyg_bold_without_symbols_and_sanitizes_xss(): void
    {
        $admin = User::factory()->create();

        $legacyArticle = Article::factory()->create([
            'slug' => 'uji-format-bold-markdown',
            'title' => 'Uji Format Bold Markdown',
            'status' => 'Terbit',
            'body' => "**Perumda Air Minum Tirta Kepri melaksanakan kegiatan penting.**\n\n## Rincian Agenda\n\n- Poin pertama\n- *Teks miring*",
        ]);

        $this->get(route('berita.show', ['slug' => $legacyArticle->slug]))
            ->assertOk()
            ->assertSee('<strong>Perumda Air Minum Tirta Kepri melaksanakan kegiatan penting.</strong>', false)
            ->assertSee('<h2>Rincian Agenda</h2>', false)
            ->assertSee('<li>Poin pertama</li>', false)
            ->assertSee('<li><em>Teks miring</em></li>', false)
            ->assertDontSee('**Perumda');

        $this->actingAs($admin)->get(route('admin.berita.edit', $legacyArticle))
            ->assertOk()
            ->assertSee('id="article-body-visual"', false)
            ->assertSee('<strong>Perumda Air Minum Tirta Kepri melaksanakan kegiatan penting.</strong>', false);

        $wysiwygPayload = $this->basePayload('publish');
        $wysiwygPayload['judul'] = 'Artikel WYSIWYG Terformat Aman';
        $wysiwygPayload['slug'] = 'artikel-wysiwyg-terformat-aman';
        $wysiwygPayload['isi'] = '<p>Informasi <b>layanan air</b> kini <i>diperbarui</i>.<script>alert(1)</script></p><p><a href="javascript:alert(2)">Tautan Jahat</a> dan <a href="https://tirtakepri.co.id">Tautan Resmi</a></p>';

        $this->actingAs($admin)->post(route('admin.berita.store'), $wysiwygPayload)
            ->assertRedirect();

        $saved = Article::query()->where('slug', 'artikel-wysiwyg-terformat-aman')->firstOrFail();

        $this->get(route('berita.show', ['slug' => $saved->slug]))
            ->assertOk()
            ->assertSee('<strong>layanan air</strong>', false)
            ->assertSee('<em>diperbarui</em>', false)
            ->assertSee('<a href="https://tirtakepri.co.id" target="_blank" rel="noopener noreferrer">Tautan Resmi</a>', false)
            ->assertDontSee('alert(1)')
            ->assertDontSee('javascript:alert(2)', false);
    }

    /**
     * Build a valid Berita CRUD payload.
     *
     * @return array<string, mixed>
     */
    private function basePayload(string $action): array
    {
        $media = ArticleDefaults::mediaLibrary()[0]['src'];

        return [
            'action' => $action,
            'judul' => 'Berita Uji Coba Layanan Tirta Kepri',
            'isi' => "TANJUNGPINANG — Konten uji coba pemeliharaan layanan air bersih.\n\nTim teknis memantau aliran di seluruh cabang.",
            'ringkasan' => 'Ringkasan uji coba layanan air bersih Tirta Kepri.',
            'status_artikel' => 'Terbit',
            'tanggal_publikasi' => '15 Desember 2026, 11:00 WIB',
            'penulis' => 'Admin Humas',
            'kategori' => ['Berita Perusahaan'],
            'featured_image_url' => $media,
        ];
    }
}
