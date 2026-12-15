@php
    $article = $article ?? \App\Models\Article::findPublishedBySlug('optimalisasi-cadangan-air-baku-waduk-tadah-hujan');
    $relatedArticles = $relatedArticles ?? \App\Models\Article::publishedList()
        ->reject(fn ($item) => $article && $item->slug === $article->slug)
        ->take(3)
        ->values();
    $paragraphs = preg_split('/\R{2,}/', trim((string) ($article->body ?? ''))) ?: [];
    $readMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) ($article->body ?? ''))) / 180));
@endphp

<x-layouts.public
    :title="($article?->title ?? 'Berita').' — Berita Tirta Kepri'"
    active-nav="berita"
    lab-label="Info Waduk Tadah Hujan"
>

    <div class="bg-light-surface-container-low py-10 md:py-14">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-8">

            <!-- Contextual Breadcrumb & Back Link -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-body text-label-sm text-light-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Beranda</a>
                    <span class="material-symbols-outlined text-label-sm" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('berita') }}" class="hover:text-light-primary transition-colors">Berita &amp; Pengumuman</a>
                    <span class="material-symbols-outlined text-label-sm" aria-hidden="true">chevron_right</span>
                    <span class="text-light-primary">Detail Artikel</span>
                </nav>

                <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-sm hover:border-light-primary transition-colors">
                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>

            <!-- 2-Column Editorial Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left Column: Full Article -->
                <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 md:p-10 flex flex-col gap-6">
                        <!-- Article Meta -->
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">{{ $article?->spotlightBadgeLabel() ?? 'Berita' }}</span>
                            <span class="inline-flex items-center gap-1.5 font-body text-label-sm text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">calendar_today</span>
                                <span>{{ $article?->displayDate() }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-body text-label-sm text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">person</span>
                                <span>{{ $article?->author }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 font-body text-label-sm text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">schedule</span>
                                <span>{{ $readMinutes }} menit baca</span>
                            </span>
                        </div>

                        <!-- Headline -->
                        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                            {{ $article?->title }}
                        </h1>

                        <!-- Lead Summary -->
                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            {{ $article?->excerpt }}
                        </p>

                        <!-- Featured Image -->
                        <figure class="flex flex-col gap-2">
                            <div class="rounded-md overflow-hidden border border-light-outline-variant">
                                <img src="{{ $article?->featured_image }}" alt="{{ $article?->title }}" class="w-full h-72 md:h-96 object-cover">
                            </div>
                            <figcaption class="font-body text-label-sm text-light-on-surface-variant">
                                Dokumentasi resmi Perumda Air Minum Tirta Kepri terkait {{ $article?->title }}.
                            </figcaption>
                        </figure>

                        <!-- Article Body -->
                        <div class="flex flex-col gap-5 max-w-prose">
                            @foreach ($paragraphs as $paragraph)
                                <p class="font-body text-body-lg text-light-on-surface leading-relaxed text-pretty">
                                    {{ $paragraph }}
                                </p>
                            @endforeach

                            <blockquote class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-5 flex flex-col gap-2">
                                <p class="font-body text-body-lg text-light-on-surface text-pretty">
                                    “Saat ini tinggi muka air waduk berada pada level aman (+14,2 meter) dengan total kapasitas tampung mencapai 12,8 juta meter kubik. Langkah pemeliharaan rutin ini menjaga kontinuitas distribusi bagi lebih dari 42.500 pelanggan aktif.”
                                </p>
                                <footer class="font-body text-label-sm text-light-primary">
                                    — Ir. Ahmad Fauzi, M.T., Direktur Utama Perumda Air Minum Tirta Kepri
                                </footer>
                            </blockquote>

                            <h2 class="font-headline text-headline-sm text-light-on-surface pt-2">
                                Fokus Pekerjaan Lapangan &amp; Imbauan Pelanggan
                            </h2>

                            <ul class="flex flex-col gap-3">
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-title-md text-light-secondary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant">Pengerukan sedimen dan pembersihan area tampungan air seluas 1.450 hektare pada zona konservasi waduk.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-title-md text-light-secondary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant">Peningkatan efisiensi instalasi pengolahan air berkapasitas produksi 450 liter per detik tanpa mengganggu jadwal aliran harian.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-title-md text-light-secondary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant">Pemantauan tekanan pipa distribusi secara berkala di wilayah Tanjungpinang Timur, Bukit Bestari, dan Bintan Timur.</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Share & Copy Link Bar -->
                        <div class="pt-6 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
                            <span class="font-headline text-label-lg text-light-on-surface">Bagikan Artikel Ini</span>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button id="copy-link-btn" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-body text-label-sm hover:border-light-primary transition-colors focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">link</span>
                                    <span id="copy-link-label">Salin Tautan</span>
                                </button>
                                <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-sm hover:bg-light-primary-container transition-colors">
                                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">newspaper</span>
                                    <span>Lihat Semua Berita</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Right Column: Related News & Quick Services -->
                <aside class="lg:col-span-4 flex flex-col gap-6">
                    <!-- Related Articles -->
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-5">
                        <h2 class="font-headline text-headline-sm text-light-on-surface border-b border-light-outline-variant pb-3">Berita Terkait</h2>

                        <div class="flex flex-col divide-y divide-light-outline-variant">
                            @forelse ($relatedArticles as $related)
                                <a href="{{ route('berita.show', ['slug' => $related->slug]) }}" class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5 group">
                                    <img src="{{ $related->featured_image }}" alt="{{ $related->title }}" class="w-20 h-16 rounded object-cover border border-light-outline-variant shrink-0">
                                    <div class="flex flex-col gap-1">
                                        <span class="font-body text-label-sm {{ $related->primary_category === 'layanan' ? 'text-light-secondary' : 'text-light-primary' }}">{{ $related->categoryPillLabel() }} • {{ $related->displayDate() }}</span>
                                        <h3 class="font-headline text-label-lg text-light-on-surface group-hover:text-light-primary transition-colors">{{ $related->title }}</h3>
                                    </div>
                                </a>
                            @empty
                                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada artikel terkait lainnya.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Quick Customer Support Card -->
                    <div class="bg-light-primary text-light-on-primary rounded-md shadow-sm p-6 flex flex-col gap-4">
                        <div class="w-11 h-11 rounded bg-light-on-primary/15 text-light-on-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">support_agent</span>
                        </div>
                        <h2 class="font-headline text-headline-sm text-light-on-primary">Butuh Bantuan Layanan?</h2>
                        <p class="font-body text-body-md text-light-on-primary/90">
                            Laporkan kebocoran pipa atau periksa tagihan air bulanan Anda secara langsung melalui kanal resmi Tirta Kepri.
                        </p>
                        <div class="flex flex-col gap-2.5 pt-1">
                            <a href="{{ route('info-pelanggan') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-primary font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                                <span>Cek Tagihan Air</span>
                            </a>
                            <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border border-light-on-primary/30 text-light-on-primary font-body text-label-lg hover:bg-light-on-primary/10 transition-colors">
                                <span>Hubungi Call Center</span>
                            </a>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </div>

</x-layouts.public>
