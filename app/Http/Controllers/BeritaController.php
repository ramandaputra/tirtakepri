<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class BeritaController extends Controller
{
    /**
     * Render the public Berita listing page with CMS-managed published articles.
     */
    public function index(): View
    {
        $articles = Article::publishedList();
        $featuredArticle = $articles->firstWhere('is_featured', true) ?? $articles->first();
        $gridArticles = $featuredArticle
            ? $articles->reject(fn (Article $item): bool => $item->slug === $featuredArticle->slug)->values()
            : $articles;

        return view('berita', [
            'featuredArticle' => $featuredArticle,
            'gridArticles' => $gridArticles,
        ]);
    }

    /**
     * Render the default featured Berita detail article route.
     */
    public function showDefault(): View
    {
        return $this->show('optimalisasi-cadangan-air-baku-waduk-tadah-hujan');
    }

    /**
     * Render a single published Berita detail article page by slug.
     */
    public function show(string $slug): View
    {
        $article = Article::findPublishedBySlug($slug);
        abort_if($article === null, 404);

        $relatedArticles = Article::publishedList()
            ->reject(fn (Article $item): bool => $item->slug === $article->slug)
            ->take(3)
            ->values();

        return view('berita-detail', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
