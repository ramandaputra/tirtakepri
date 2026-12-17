@php
    $selectedStatus = old('status_artikel', $article->status);
    $selectedCategories = (array) old('kategori', $article->categories ?? ['Berita Perusahaan']);
    $isFeatured = old('is_featured') !== null
        ? (bool) old('is_featured')
        : (bool) $article->is_featured;
    $currentImage = old('featured_image_url', $article->featured_image);
    $mediaLibrary = \App\Support\ArticleDefaults::mediaLibrary();
    $toolbarButtons = [
        ['action' => 'bold', 'icon' => 'format_bold', 'label' => 'Tebal'],
        ['action' => 'italic', 'icon' => 'format_italic', 'label' => 'Miring'],
        ['action' => 'heading', 'icon' => 'title', 'label' => 'Subjudul'],
    ];
    $toolbarExtras = [
        ['action' => 'list', 'icon' => 'format_list_bulleted', 'label' => 'Daftar Poin'],
        ['action' => 'quote', 'icon' => 'format_quote', 'label' => 'Kutipan'],
        ['action' => 'link', 'icon' => 'link', 'label' => 'Tautan'],
        ['action' => 'clear', 'icon' => 'format_clear', 'label' => 'Hapus Format'],
    ];
    $initialBodyRaw = (string) old('isi', $article->body ?? '');
    $initialBodyHtml = \App\Support\RichTextFormatter::toHtml($initialBodyRaw);
    $formAction = $isEditing
        ? route('admin.berita.update', $article)
        : route('admin.berita.store');
    $previewUrl = $isEditing && $article->status === 'Terbit'
        ? route('berita.show', ['slug' => $article->slug])
        : route('berita');
    $pageHeading = $isEditing ? 'Edit Artikel Berita' : 'Tulis Berita Baru';
    $publishLabel = $isEditing ? 'Perbarui Berita' : 'Terbitkan Berita';
@endphp

<x-layouts.admin
    :title="$pageHeading.' — Control Panel Tirta Kepri'"
    active-nav="berita"
    :record-status="$selectedStatus === 'Terbit' ? 'published' : 'draft'"
>
    <x-slot:toolbar>
        <!-- Contextual Editor Action Bar -->
        <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 md:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebar-toggle-btn" type="button" aria-label="Tutup menu navigasi admin" aria-controls="admin-sidebar" aria-expanded="true" title="Buka/Tutup navigasi" class="hidden lg:inline-flex items-center justify-center p-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container transition-colors focus:outline-none focus:ring-2 focus:ring-light-primary/20 shrink-0">
                    <span id="sidebar-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">menu_open</span>
                </button>
                <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-body text-label-sm transition-colors duration-state-change shrink-0">
                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_back</span>
                    <span>Daftar Berita</span>
                </a>
                <h1 class="hidden sm:inline-block font-headline text-label-lg text-light-on-surface truncate">{{ $pageHeading }}</h1>
                <span id="post-status-pill" class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $selectedStatus === 'Terbit' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-variant text-light-on-surface-variant' }} font-body text-label-sm shrink-0">{{ $selectedStatus }}</span>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <button id="save-draft-btn" form="news-editor-form" type="submit" name="action" value="draft" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <span>Simpan Draft</span>
                </button>

                <a href="{{ $previewUrl }}" class="hidden md:inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:border-light-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    <span>Pratinjau</span>
                </a>

                <button id="publish-btn" form="news-editor-form" type="submit" name="action" value="publish" class="inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">publish</span>
                    <span>{{ $publishLabel }}</span>
                </button>
            </div>
        </header>
    </x-slot:toolbar>

    <x-slot:banner>
        <!-- Save Toast Banner -->
        <div id="editor-toast" @if (! session('status')) hidden @endif class="bg-light-secondary-container text-light-on-secondary-container border-b border-light-secondary/20 px-4 md:px-8 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                <span id="editor-toast-text" class="font-body text-label-lg">{{ session('status', 'Artikel berita berhasil diperbarui dan dipublikasikan.') }}</span>
            </div>
            <button id="close-toast-btn" type="button" aria-label="Tutup notifikasi" class="p-1 rounded hover:bg-light-on-secondary-container/10">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
        </div>
    </x-slot:banner>

    <form id="news-editor-form" method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <!-- Left Column: Title, Slug, Body Content & Excerpt -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Title & Permalink Card -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="article-title-input" class="font-body text-label-lg text-light-on-surface">Judul Berita</label>
                    <input id="article-title-input" name="judul" type="text" required placeholder="Masukkan judul berita..." value="{{ old('judul', $article->title) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-3 font-headline text-headline-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5 pt-1">
                    <label for="article-slug-input" class="font-body text-label-sm text-light-on-surface-variant">Slug Permalink URL (opsional, dibuat otomatis dari judul jika dikosongkan)</label>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-label-sm text-light-on-surface-variant shrink-0">{{ url('/berita') }}/</span>
                        <input id="article-slug-input" name="slug" type="text" placeholder="contoh-judul-berita" value="{{ old('slug', $article->slug) }}" class="flex-1 rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-mono text-mono-md text-light-primary focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Content Editor Card -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden flex flex-col">
                <!-- Formatting Toolbar -->
                <div class="bg-light-surface-container-low border-b border-light-outline-variant px-4 py-2.5 flex flex-wrap items-center gap-1.5">
                    @foreach ($toolbarButtons as $btn)
                        <button type="button" data-format-action="{{ $btn['action'] }}" aria-label="{{ $btn['label'] }}" class="p-2 rounded hover:bg-light-surface-container text-light-on-surface transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $btn['icon'] }}</span>
                        </button>
                    @endforeach
                    <span class="w-px h-5 bg-light-outline-variant mx-1" aria-hidden="true"></span>
                    @foreach ($toolbarExtras as $btn)
                        <button type="button" data-format-action="{{ $btn['action'] }}" aria-label="{{ $btn['label'] }}" class="p-2 rounded hover:bg-light-surface-container text-light-on-surface transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $btn['icon'] }}</span>
                        </button>
                    @endforeach
                    <label for="featured-image-input" aria-label="Sisipkan Media" class="cursor-pointer p-2 rounded hover:bg-light-surface-container text-light-on-surface transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_photo_alternate</span>
                    </label>
                </div>

                <!-- Body Editor -->
                <div class="p-6 flex flex-col gap-2">
                    <label for="article-body-input" class="sr-only">Isi Artikel Berita</label>
                    <div
                        id="article-body-visual"
                        contenteditable="true"
                        role="textbox"
                        aria-multiline="true"
                        aria-label="Isi Artikel Berita"
                        data-placeholder="Tuliskan isi berita lengkap di sini. Blok teks lalu klik Tebal, Miring, Subjudul, atau Daftar Poin di toolbar atas."
                        hidden
                        class="article-prose min-h-[320px] max-h-[640px] overflow-y-auto w-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-4 text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                    >{!! $initialBodyHtml !!}</div>
                    <textarea id="article-body-input" name="isi" rows="12" required placeholder="Tuliskan isi berita lengkap di sini. Pisahkan paragraf dengan baris kosong." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-4 font-body text-body-lg text-light-on-surface leading-relaxed focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ $initialBodyRaw }}</textarea>
                    <p id="article-body-error" hidden class="font-body text-label-sm text-light-error">
                        Isi artikel berita wajib diisi sebelum disimpan atau diterbitkan.
                    </p>
                </div>
            </div>

            <!-- Excerpt / Ringkasan Card -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="article-excerpt-input" class="font-body text-label-lg text-light-on-surface">Ringkasan Berita (Excerpt)</label>
                    <textarea id="article-excerpt-input" name="ringkasan" rows="3" required placeholder="Ringkasan singkat yang tampil pada daftar berita..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('ringkasan', $article->excerpt) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right Column: Publishing Settings, Categories & Featured Image -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Status & Jadwal Card -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-md text-light-on-surface border-b border-light-outline-variant pb-3">Pengaturan Publikasi</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="article-status-select" class="font-body text-label-sm text-light-on-surface-variant">Status Artikel</label>
                    <select id="article-status-select" name="status_artikel" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="Terbit" @selected($selectedStatus === 'Terbit')>Terbit (Publik)</option>
                        <option value="Draft" @selected($selectedStatus === 'Draft')>Draft (Disimpan)</option>
                        <option value="Menunggu" @selected($selectedStatus === 'Menunggu')>Menunggu Tinjauan</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="article-date-input" class="font-body text-label-sm text-light-on-surface-variant">Tanggal Publikasi</label>
                    <input id="article-date-input" name="tanggal_publikasi" type="text" required value="{{ old('tanggal_publikasi', $article->published_label) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5 pt-2 border-t border-light-outline-variant">
                    <label for="article-author-input" class="font-body text-label-sm text-light-on-surface-variant">Penulis</label>
                    <input id="article-author-input" name="penulis" type="text" required value="{{ old('penulis', $article->author) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-label-lg text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <label class="inline-flex items-center gap-2.5 pt-1 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked($isFeatured) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="font-body text-label-sm text-light-on-surface">Jadikan Berita Utama (Sorotan Atas)</span>
                </label>
            </div>

            <!-- Kategori Card -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-md text-light-on-surface border-b border-light-outline-variant pb-3">Kategori Berita</h2>
                <div class="flex flex-col gap-2.5">
                    @foreach (\App\Models\Article::CATEGORY_OPTIONS as $category)
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="kategori[]" value="{{ $category }}" @checked(in_array($category, $selectedCategories, true)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                            <span class="font-body text-body-md text-light-on-surface">{{ $category }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Gambar Utama (Featured Image) Card -->
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-md text-light-on-surface border-b border-light-outline-variant pb-3">Gambar Utama</h2>

                <div class="rounded overflow-hidden border border-light-outline-variant">
                    <img id="featured-image-preview" data-image-preview="featured-image-input" src="{{ $currentImage }}" alt="Pratinjau Gambar Utama Berita" class="w-full h-44 object-cover">
                </div>

                <input id="featured-image-url-input" name="featured_image_url" type="hidden" value="{{ $currentImage }}">
                <input id="featured-image-input" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                <label for="featured-image-input" class="cursor-pointer inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface font-body text-label-sm hover:border-light-primary transition-colors">
                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">upload</span>
                    <span>Unggah Foto Baru</span>
                </label>

                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm text-light-on-surface-variant">Pilih dari Pustaka Media:</span>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($mediaLibrary as $media)
                            @php
                                $isSelectedMedia = $currentImage === $media['src'];
                            @endphp
                            <button type="button" data-img="{{ $media['src'] }}" class="media-pick-btn rounded overflow-hidden {{ $isSelectedMedia ? 'border-2 border-light-primary' : 'border border-light-outline-variant hover:border-light-primary' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                                <img src="{{ $media['src'] }}" alt="{{ $media['alt'] }}" class="w-full h-12 object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Mobile Action Bar -->
            <div class="flex sm:hidden flex-col gap-2">
                <button form="news-editor-form" type="submit" name="action" value="draft" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                    <span>Simpan Draft</span>
                </button>
            </div>
        </div>
    </form>

    @if ($isEditing)
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
            <span class="font-body text-body-md text-light-on-surface-variant">Hapus artikel ini secara permanen dari Control Panel dan situs publik.</span>
            <form method="POST" action="{{ route('admin.berita.destroy', $article) }}" data-confirm-delete="Hapus artikel &quot;{{ $article->title }}&quot;?">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded border border-light-error text-light-error bg-light-surface-container-lowest hover:bg-light-error-container font-body text-label-lg transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                    <span>Hapus Berita Ini</span>
                </button>
            </form>
        </div>
    @endif
</x-layouts.admin>
