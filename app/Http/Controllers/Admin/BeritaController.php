<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBeritaBannerContentRequest;
use App\Http\Requests\UpdateBeritaContentRequest;
use App\Models\Article;
use App\Models\LandingContent;
use App\Support\ArticleDefaults;
use App\Support\CmsImageStorage;
use App\Support\LandingContentDefaults;
use App\Support\RichTextFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BeritaController extends Controller
{
    /**
     * Display the Control Panel list of all Berita articles with search and CRUD actions.
     */
    public function index(): View
    {
        $articles = Article::query()
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $counts = [
            'all' => $articles->count(),
            'Terbit' => $articles->where('status', 'Terbit')->count(),
            'Draft' => $articles->where('status', 'Draft')->count(),
            'Menunggu' => $articles->where('status', 'Menunggu')->count(),
        ];

        $bannerRecord = LandingContent::findBySlug('berita-banner');

        return view('admin.berita.index', [
            'articles' => $articles,
            'counts' => $counts,
            'banner' => LandingContent::editableDataFor('berita-banner'),
            'bannerStatus' => $bannerRecord?->status ?? 'published',
        ]);
    }

    /**
     * Persist draft or published updates for the Berita page header banner.
     */
    public function updateBanner(UpdateBeritaBannerContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $existing = LandingContent::editableDataFor('berita-banner');
        $payload = LandingContentDefaults::mergeForSlug('berita-banner', $validated['banner']);

        LandingContent::saveContent('berita-banner', $validated['action'], $payload, $existing);

        $message = $validated['action'] === 'publish'
            ? 'Banner halaman Berita berhasil diterbitkan ke situs publik.'
            : 'Draf perubahan banner Berita tersimpan.';

        return redirect()
            ->route('admin.berita.index')
            ->with('status', $message);
    }

    /**
     * Display the Control Panel form to create a new Berita article.
     */
    public function create(): View
    {
        $article = new Article([
            'title' => '',
            'slug' => '',
            'excerpt' => '',
            'body' => '',
            'primary_category' => 'berita',
            'categories' => ['Berita Perusahaan'],
            'is_featured' => false,
            'status' => 'Draft',
            'author' => auth()->user()?->name ?? 'Admin Humas',
            'featured_image' => ArticleDefaults::mediaLibrary()[0]['src'],
            'published_label' => now()->locale('id')->translatedFormat('d F Y, H:i').' WIB',
        ]);

        return view('admin.edit-berita', [
            'article' => $article,
            'isEditing' => false,
        ]);
    }

    /**
     * Store a newly created Berita article in the database.
     */
    public function store(UpdateBeritaContentRequest $request): RedirectResponse
    {
        $attributes = $this->buildArticlePayload($request);

        if ($attributes['is_featured']) {
            Article::query()->update(['is_featured' => false]);
        }

        $article = Article::query()->create($attributes);

        $message = $request->validated('action') === 'publish'
            ? 'Artikel berita baru berhasil dibuat dan diterbitkan.'
            : 'Artikel berita baru disimpan sebagai draf.';

        return redirect()
            ->route('admin.berita.edit', $article)
            ->with('status', $message);
    }

    /**
     * Display the Control Panel editor for an existing Berita article.
     */
    public function edit(Article $article): View
    {
        return view('admin.edit-berita', [
            'article' => $article,
            'isEditing' => true,
        ]);
    }

    /**
     * Persist updates to an existing Berita article.
     */
    public function update(UpdateBeritaContentRequest $request, Article $article): RedirectResponse
    {
        $attributes = $this->buildArticlePayload($request, $article);

        if ($attributes['is_featured']) {
            Article::query()
                ->where('id', '!=', $article->id)
                ->update(['is_featured' => false]);
        }

        $article->update($attributes);

        $message = $request->validated('action') === 'publish'
            ? 'Artikel berita berhasil diperbarui dan dipublikasikan ke halaman Berita.'
            : 'Perubahan berita disimpan sebagai draf.';

        return redirect()
            ->route('admin.berita.edit', $article)
            ->with('status', $message);
    }

    /**
     * Delete a Berita article from the database.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $deletedTitle = $article->title;
        $article->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('status', "Artikel berita \"{$deletedTitle}\" berhasil dihapus.");
    }

    /**
     * Build normalized Article attributes from validated request inputs.
     *
     * @return array<string, mixed>
     */
    private function buildArticlePayload(UpdateBeritaContentRequest $request, ?Article $existing = null): array
    {
        $validated = $request->validated();
        $action = $validated['action'];

        $selectedCategories = array_values($validated['kategori'] ?? ['Berita Perusahaan']);
        $isFeatured = (bool) ($validated['is_featured'] ?? false)
            || in_array('Berita Utama (Featured)', $selectedCategories, true);

        if ($isFeatured && ! in_array('Berita Utama (Featured)', $selectedCategories, true)) {
            $selectedCategories[] = 'Berita Utama (Featured)';
        }

        $status = $action === 'publish'
            ? 'Terbit'
            : ($validated['status_artikel'] === 'Terbit' ? 'Draft' : $validated['status_artikel']);

        $featuredImage = $existing?->featured_image ?? ArticleDefaults::mediaLibrary()[0]['src'];
        $candidateUrl = trim((string) ($validated['featured_image_url'] ?? ''));
        if ($candidateUrl !== '') {
            $featuredImage = $candidateUrl;
        }
        if ($request->hasFile('featured_image')) {
            $featuredImage = CmsImageStorage::storePublic($request->file('featured_image'), 'berita');
        }

        $slugSource = trim((string) ($validated['slug'] ?? ''));
        $slug = Article::uniqueSlug(
            $slugSource !== '' ? $slugSource : $validated['judul'],
            $existing?->id,
        );

        $rawBody = (string) $validated['isi'];
        $body = RichTextFormatter::containsHtmlTags($rawBody)
            ? RichTextFormatter::sanitize($rawBody)
            : $rawBody;

        return [
            'slug' => $slug,
            'title' => $validated['judul'],
            'excerpt' => $validated['ringkasan'],
            'body' => $body,
            'primary_category' => Article::inferPrimaryCategory($selectedCategories),
            'categories' => $selectedCategories,
            'is_featured' => $isFeatured,
            'status' => $status,
            'author' => $validated['penulis'],
            'featured_image' => $featuredImage,
            'published_label' => $validated['tanggal_publikasi'],
            'published_at' => $status === 'Terbit'
                ? ($existing?->published_at ?? now())
                : $existing?->published_at,
        ];
    }
}
