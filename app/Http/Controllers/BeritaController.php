<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BeritaController extends Controller
{
    /**
     * Render the public Berita listing page with CMS-managed published articles.
     */
    public function index(Request $request): View
    {
        $activeCategory = (string) $request->query('kategori', 'semua');
        if (! in_array($activeCategory, ['semua', 'berita', 'pengumuman', 'layanan'], true)) {
            $activeCategory = 'semua';
        }

        $searchQuery = trim((string) $request->query('q', ''));
        $isDefaultView = $activeCategory === 'semua' && $searchQuery === '';

        $articles = Article::publishedList();
        $spotlight = $isDefaultView
            ? ($articles->firstWhere('is_featured', true) ?? $articles->first())
            : null;

        $filtered = $articles->filter(function (Article $item) use ($activeCategory, $searchQuery, $spotlight): bool {
            if ($spotlight && $item->slug === $spotlight->slug) {
                return false;
            }

            if ($activeCategory !== 'semua' && $item->primary_category !== $activeCategory) {
                return false;
            }

            if ($searchQuery !== '') {
                $haystack = mb_strtolower($item->title.' '.$item->excerpt.' '.$item->body);
                if (! str_contains($haystack, mb_strtolower($searchQuery))) {
                    return false;
                }
            }

            return true;
        })->values();

        $perPage = 9;
        $totalFiltered = $filtered->count();
        $maxPage = max(1, (int) ceil($totalFiltered / $perPage));
        $currentPage = min($maxPage, max(1, (int) $request->query('page', 1)));

        $gridArticles = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $totalFiltered,
            $perPage,
            $currentPage,
            [
                'path' => route('berita'),
                'query' => array_filter([
                    'kategori' => $activeCategory !== 'semua' ? $activeCategory : null,
                    'q' => $searchQuery !== '' ? $searchQuery : null,
                ]),
            ],
        );

        return view('berita', [
            'featuredArticle' => ($isDefaultView && $currentPage === 1) ? $spotlight : null,
            'gridArticles' => $gridArticles,
            'activeCategory' => $activeCategory,
            'searchQuery' => $searchQuery,
            'totalCount' => $articles->count(),
        ]);
    }

    /**
     * Render the default featured Berita detail article route.
     */
    public function showDefault(): View
    {
        $articles = Article::publishedList();
        $featured = $articles->firstWhere('is_featured', true) ?? $articles->first();

        return $this->show($featured?->slug ?? 'percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara');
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
