@php
    $statusBadgeClasses = [
        'Terbit' => 'bg-light-secondary-container text-light-on-secondary-container',
        'Draft' => 'bg-light-surface-variant text-light-primary',
        'Menunggu' => 'bg-light-tertiary-container text-light-on-tertiary-container',
    ];
@endphp

<x-layouts.admin
    title="Kelola Berita — Control Panel CMS Tirta Kepri"
    active-nav="berita"
    search-placeholder="Cari judul, ringkasan, atau penulis berita..."
    search-aria-label="Cari artikel berita"
>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-light-on-surface">Daftar Artikel Berita &amp; Pengumuman</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Buat berita baru, sunting konten terbit atau draf, maupun hapus artikel yang sudah tidak diperlukan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                <span>Pratinjau Berita</span>
            </a>
            <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tulis Berita Baru</span>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-md border border-light-secondary/30 bg-light-secondary-container text-light-on-secondary-container px-4 py-3 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span class="font-body text-label-lg">{{ session('status') }}</span>
        </div>
    @endif

    <!-- Header Banner Halaman Berita -->
    <form id="edit-berita-banner-form" method="POST" action="{{ route('admin.berita.banner.update') }}" data-editor-section="banner header berita breadcrumb judul deskripsi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 flex flex-col gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-headline text-title-md text-light-on-surface">Banner Halaman Berita</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Kelola judul dan keterangan atas pada halaman daftar Berita publik.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full {{ ($bannerStatus ?? 'published') === 'published' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-variant text-light-primary' }} font-body text-label-sm">
                {{ ($bannerStatus ?? 'published') === 'published' ? 'Terbit' : 'Draf' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1">
                <label for="berita-banner-breadcrumb" class="font-body text-label-sm text-light-on-surface-variant">Teks Breadcrumb</label>
                <input id="berita-banner-breadcrumb" name="banner[breadcrumb]" type="text" required value="{{ old('banner.breadcrumb', $banner['breadcrumb']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
            </div>
            <div class="md:col-span-2 flex flex-col gap-1">
                <label for="berita-banner-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Utama Banner</label>
                <input id="berita-banner-judul" name="banner[judul]" type="text" required value="{{ old('banner.judul', $banner['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
            </div>
            <div class="md:col-span-3 flex flex-col gap-1">
                <label for="berita-banner-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Singkat Banner</label>
                <textarea id="berita-banner-deskripsi" name="banner[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('banner.deskripsi', $banner['deskripsi']) }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 pt-1">
            <button type="submit" name="action" value="draft" class="px-4 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                Simpan Draf Banner
            </button>
            <button type="submit" name="action" value="publish" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">save</span>
                <span>Simpan Banner</span>
            </button>
        </div>
    </form>

    <!-- Status Filter Tabs -->
    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
        <div id="berita-status-tabs" class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status berita">
            <button type="button" data-article-status="all" class="px-3.5 py-1.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg transition-colors">Semua ({{ $counts['all'] }})</button>
            <button type="button" data-article-status="Terbit" class="px-3.5 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg transition-colors">Terbit ({{ $counts['Terbit'] }})</button>
            <button type="button" data-article-status="Draft" class="px-3.5 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg transition-colors">Draft ({{ $counts['Draft'] }})</button>
            <button type="button" data-article-status="Menunggu" class="px-3.5 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg transition-colors">Menunggu ({{ $counts['Menunggu'] }})</button>
        </div>

        <span class="font-body text-label-sm text-light-on-surface-variant">
            Total {{ $counts['all'] }} artikel tersimpan di database
        </span>
    </div>

    <!-- Article List -->
    <div id="admin-articles-list" class="flex flex-col gap-4">
        @forelse ($articles as $article)
            @php
                $pillClass = $statusBadgeClasses[$article->status] ?? $statusBadgeClasses['Draft'];
            @endphp
            <article
                data-editor-section="{{ $article->title }} {{ $article->excerpt }} {{ $article->author }} {{ $article->categoryPillLabel() }}"
                data-article-row-status="{{ $article->status }}"
                class="admin-article-row bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 md:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4"
            >
                <div class="flex items-start gap-4 min-w-0 flex-1">
                    <img src="{{ $article->featured_image }}" alt="{{ $article->title }}" class="w-24 h-20 rounded object-cover border border-light-outline-variant shrink-0">
                    <div class="flex flex-col gap-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full {{ $pillClass }} font-body text-label-sm">{{ $article->status }}</span>
                            @if ($article->is_featured)
                                <span class="px-2.5 py-0.5 rounded-full bg-light-primary text-light-on-primary font-body text-label-sm">Berita Utama</span>
                            @endif
                            <span class="px-2.5 py-0.5 rounded-full {{ $article->categoryPillClasses() }} font-body text-label-sm">{{ $article->categoryPillLabel() }}</span>
                            <span class="font-body text-label-sm text-light-on-surface-variant">{{ $article->displayDate() }}</span>
                        </div>
                        <h2 class="font-headline text-title-md text-light-on-surface truncate">{{ $article->title }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $article->excerpt }}</p>
                        <div class="flex flex-wrap items-center gap-3 text-label-sm font-body text-light-on-surface-variant">
                            <span>Penulis: {{ $article->author }}</span>
                            <span class="font-mono text-light-primary">/berita/{{ $article->slug }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    @if ($article->status === 'Terbit')
                        <a href="{{ route('berita.show', ['slug' => $article->slug]) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface font-body text-label-sm hover:border-light-primary transition-colors">
                            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">visibility</span>
                            <span>Lihat</span>
                        </a>
                    @endif

                    <a href="{{ route('admin.berita.edit', $article) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-sm hover:bg-light-primary-container transition-colors">
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">edit</span>
                        <span>Edit</span>
                    </a>

                    <form method="POST" action="{{ route('admin.berita.destroy', $article) }}" data-confirm-delete="Hapus artikel &quot;{{ $article->title }}&quot;?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-light-error text-light-error bg-light-surface-container-lowest hover:bg-light-error-container font-body text-label-sm transition-colors">
                            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">delete</span>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-8 text-center flex flex-col items-center gap-3">
                <p class="font-body text-body-lg text-light-on-surface-variant">Belum ada artikel berita tersimpan.</p>
                <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tulis Berita Pertama</span>
                </a>
            </div>
        @endforelse

        <div id="admin-berita-empty" hidden class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 text-center font-body text-body-md text-light-on-surface-variant">
            Tidak ada artikel berita yang cocok dengan filter status atau kata kunci tersebut.
        </div>
    </div>
</x-layouts.admin>
