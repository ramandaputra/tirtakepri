@php
    $activeCategory = $activeCategory ?? 'semua';
    $searchQuery = $searchQuery ?? '';
    $articles = $articles ?? \App\Models\Article::publishedList();
    if (! isset($gridArticles)) {
        $featuredArticle = $featuredArticle ?? ($articles->firstWhere('is_featured', true) ?? $articles->first());
        $gridArticles = $featuredArticle
            ? $articles->reject(fn ($item) => $item->slug === $featuredArticle->slug)->values()
            : $articles;
    }
    $totalCount = $totalCount ?? $articles->count();
    $isPaginated = $gridArticles instanceof \Illuminate\Pagination\LengthAwarePaginator;
    $categoryTabs = [
        'semua' => 'Semua',
        'berita' => 'Berita',
        'pengumuman' => 'Pengumuman',
        'layanan' => 'Layanan',
    ];
@endphp

<x-layouts.public
    title="Berita — Perusahaan Umum Daerah Air Minum Tirta Kepri"
    active-nav="berita"
    lab-label="Info Waduk Tadah Hujan"
>

    <!-- Page Header Banner -->
    <section class="bg-light-inverse-surface text-light-inverse-on-surface py-14 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-4" data-reveal="up">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-label-sm text-light-inverse-on-surface/80">
                <a href="{{ route('home') }}" class="hover:text-light-inverse-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-label-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-inverse-primary">Berita &amp; Pengumuman</span>
            </nav>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
                Berita &amp; Pengumuman Resmi
            </h1>

            <p class="font-body text-body-lg text-light-inverse-on-surface/90 max-w-prose text-pretty">
                Informasi terkini seputar pemeliharaan jaringan distribusi, pemantauan waduk tadah hujan, dan peningkatan layanan pelanggan Tirta Kepri.
            </p>
        </div>
    </section>

    @if ($featuredArticle)
        <!-- SECTION 1: FEATURED ARTICLE -->
        <section class="bg-light-surface-container-low py-12 md:py-16">
            <div class="max-w-[1200px] mx-auto px-4 md:px-6">
                <article data-reveal="up" data-reveal-delay="60" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    <div class="lg:col-span-6">
                        <img src="{{ $featuredArticle->featured_image }}" alt="{{ $featuredArticle->title }}" class="w-full h-72 lg:h-full object-cover">
                    </div>
                    <div class="lg:col-span-6 p-6 md:p-10 flex flex-col justify-between gap-6">
                        <div class="flex flex-col gap-4">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">{{ $featuredArticle->spotlightBadgeLabel() }}</span>
                                <span class="font-body text-label-sm text-light-on-surface-variant">{{ $featuredArticle->displayDate() }}</span>
                            </div>
                            <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface text-balance">
                                {{ $featuredArticle->title }}
                            </h2>
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                                {{ $featuredArticle->excerpt }}
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('berita.show', ['slug' => $featuredArticle->slug]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    @endif

    <!-- SECTION 2: FILTER & 3-COLUMN POST GRID -->
    <section id="daftar-berita" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <!-- Filter Tabs & Search Bar -->
            <div data-reveal="up" class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-8 mb-8 border-b border-light-outline-variant">
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter Kategori Berita">
                    @foreach ($categoryTabs as $tabKey => $tabLabel)
                        @php
                            $tabActive = $activeCategory === $tabKey;
                            $tabUrl = route('berita', array_filter([
                                'kategori' => $tabKey !== 'semua' ? $tabKey : null,
                                'q' => $searchQuery !== '' ? $searchQuery : null,
                            ])).'#daftar-berita';
                        @endphp
                        <a
                            href="{{ $tabUrl }}"
                            data-filter="{{ $tabKey }}"
                            @if ($tabActive) aria-current="true" @endif
                            class="news-filter-btn px-4 py-2 rounded font-body text-label-lg transition-colors duration-state-change {{ $tabActive ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant hover:text-light-primary' }}"
                        >
                            {{ $tabLabel }}
                        </a>
                    @endforeach
                </div>

                <form id="news-search-form" method="GET" action="{{ route('berita') }}#daftar-berita" class="relative w-full md:w-80 flex items-center gap-2">
                    @if ($activeCategory !== 'semua')
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <div class="relative flex-1">
                        <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input id="news-search-input" name="q" type="search" value="{{ $searchQuery }}" aria-label="Cari berita atau pengumuman" placeholder="Cari berita atau pengumuman..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <button type="submit" aria-label="Cari" class="inline-flex items-center justify-center px-3.5 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:border-light-primary hover:text-light-primary transition-colors duration-state-change shrink-0">
                        Cari
                    </button>
                </form>
            </div>

            @if ($activeCategory !== 'semua' || $searchQuery !== '' || ($isPaginated && $gridArticles->lastPage() > 1))
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6 font-body text-body-md text-light-on-surface-variant">
                    <span>
                        @if ($isPaginated)
                            Menampilkan {{ $gridArticles->firstItem() ?? 0 }}–{{ $gridArticles->lastItem() ?? 0 }} dari {{ $gridArticles->total() }} berita
                            @if ($activeCategory === 'semua' && $searchQuery === '')
                                (total {{ $totalCount }} publikasi termasuk berita utama)
                            @endif
                        @else
                            Menampilkan {{ $gridArticles->count() }} berita
                        @endif
                    </span>
                    @if ($activeCategory !== 'semua' || $searchQuery !== '')
                        <a href="{{ route('berita') }}#daftar-berita" class="inline-flex items-center gap-1 text-label-lg text-light-primary hover:underline">
                            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">close</span>
                            <span>Reset Filter</span>
                        </a>
                    @endif
                </div>
            @endif

            <!-- Dynamic Published Article Grid -->
            <div id="news-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-fr items-stretch">
                @forelse ($gridArticles as $item)
                    <article data-category="{{ $item->primary_category }}" data-reveal="up" data-reveal-delay="{{ ($loop->index % 3) * 80 }}" class="news-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden flex flex-col">
                        <img src="{{ $item->featured_image }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full {{ $item->categoryPillClasses() }} font-body text-label-sm">{{ $item->categoryPillLabel() }}</span>
                                    <span class="font-body text-label-sm text-light-on-surface-variant">{{ $item->displayDate() }}</span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $item->title }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->excerpt }}</p>
                            </div>
                            <a href="{{ route('berita.show', ['slug' => $item->slug]) }}" class="inline-flex items-center gap-1 font-body text-label-lg text-light-primary hover:underline">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">chevron_right</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 p-8 rounded-md border border-light-outline-variant bg-light-surface-container-low text-center font-body text-body-md text-light-on-surface-variant">
                        {{ $featuredArticle ? 'Lihat artikel utama di atas untuk berita terbaru saat ini.' : 'Belum ada berita atau pengumuman yang diterbitkan.' }}
                    </div>
                @endforelse
            </div>

            <!-- Pagination Navigation -->
            <nav aria-label="Navigasi Halaman Berita" class="pt-12 flex flex-wrap items-center justify-center gap-2">
                @if ($isPaginated && $gridArticles->lastPage() > 1)
                    @if ($gridArticles->onFirstPage())
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant/50 cursor-not-allowed" aria-disabled="true">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        </span>
                    @else
                        <a href="{{ $gridArticles->previousPageUrl() }}#daftar-berita" aria-label="Halaman sebelumnya" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        </a>
                    @endif

                    @for ($page = 1; $page <= $gridArticles->lastPage(); $page++)
                        @if ($page === $gridArticles->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary text-light-on-primary font-body text-label-lg">{{ $page }}</span>
                        @else
                            <a href="{{ $gridArticles->url($page) }}#daftar-berita" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:border-light-primary hover:text-light-primary transition-colors duration-state-change">{{ $page }}</a>
                        @endif
                    @endfor

                    @if ($gridArticles->hasMorePages())
                        <a href="{{ $gridArticles->nextPageUrl() }}#daftar-berita" aria-label="Halaman berikutnya" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-primary hover:text-light-primary transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant/50 cursor-not-allowed" aria-disabled="true">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                        </span>
                    @endif
                @else
                    <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary text-light-on-primary font-body text-label-lg">1</span>
                @endif
            </nav>
        </div>
    </section>

</x-layouts.public>
