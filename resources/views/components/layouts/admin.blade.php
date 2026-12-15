@props([
    'title' => 'Control Panel CMS — Perumda Air Minum Tirta Kepri',
    'activeNav' => 'beranda',
    'recordStatus' => 'published',
    'statusLabel' => null,
    'statusIcon' => null,
    'searchPlaceholder' => 'Cari bagian editor...',
    'searchAriaLabel' => 'Cari bagian editor',
    'pageTitle' => '',
    'pageDescription' => '',
    'previewUrl' => route('home'),
    'previewLabel' => 'Pratinjau Halaman',
])

@php
    $isPublished = $recordStatus === 'published';
    $resolvedStatusLabel = $isPublished ? ($statusLabel ?? 'Halaman Terbit') : 'Draf Tersimpan';
    $resolvedStatusIcon = $isPublished ? ($statusIcon ?? 'check_circle') : 'edit_note';
    $unreadMessagesCount = \App\Models\ContactMessage::unreadCount();

    $navItems = [
        [
            'key' => 'beranda',
            'label' => 'Beranda',
            'icon' => 'home',
            'route' => route('admin.beranda.edit'),
        ],
        [
            'key' => 'profil',
            'label' => 'Profil',
            'icon' => 'corporate_fare',
            'route' => route('admin.profil.edit'),
        ],
        [
            'key' => 'info-pelanggan',
            'label' => 'Info Pelanggan',
            'icon' => 'support_agent',
            'route' => route('admin.info-pelanggan.edit'),
        ],
        [
            'key' => 'berita',
            'label' => 'Berita',
            'icon' => 'newspaper',
            'route' => route('admin.berita.index'),
        ],
        [
            'key' => 'kontak',
            'label' => 'Kontak',
            'icon' => 'contact_phone',
            'route' => route('admin.kontak.edit'),
        ],
    ];

    $upcomingItems = [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Left Admin Sidebar -->
        <aside id="admin-sidebar" class="w-full lg:w-64 shrink-0 bg-light-inverse-surface text-light-inverse-on-surface flex flex-col justify-between lg:min-h-screen border-b lg:border-b-0 lg:border-r border-light-outline-variant/20">
            <div class="flex flex-col">
                <!-- Brand Header -->
                <div class="p-5 border-b border-light-outline-variant/20 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="bg-light-surface-container-lowest rounded p-1.5 shrink-0">
                            <img src="https://lh3.googleusercontent.com/aida/ALJJyrD_2ZxOxbIeiiOm33KqV9dFNQCuI0tEBCZp0x4NQbzeYlXpjFMNVCnDYDNxIj2YUz-w1YCJuUMjbPQhN3E1HLHYpMMVaO6YPDuyxSclQvgxzvpnBKDiT6HfKjhJxQUkAYGqtFMo_8BELjY147ysPGWnycMF7trA2dgICwYC50L4qqtLWX0GgNSy3KllFpZZ1xJoiuEixdcnqY0dd3-IJfwKnZ1NEDvgUBwow0rLipDtROe-jn5G7yXJf74" alt="Logo Tirta Kepri" class="h-8 w-auto object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline text-label-lg text-light-on-primary leading-tight">Tirta Kepri</span>
                            <span class="font-body text-label-sm text-light-inverse-primary">Panel Admin CMS</span>
                        </div>
                    </div>
                    <button id="sidebar-mobile-toggle" type="button" aria-label="Tampilkan menu admin" aria-expanded="false" aria-controls="admin-nav" class="lg:hidden p-2 rounded text-light-inverse-on-surface hover:bg-light-on-primary/10 focus:outline-none focus:ring-2 focus:ring-light-primary/40">
                        <span id="sidebar-mobile-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
                    </button>
                </div>

                <!-- Admin Navigation -->
                <nav id="admin-nav" aria-label="Editor Konten Halaman Navbar" class="hidden lg:flex flex-col gap-1 p-4">
                    <div class="pb-1.5 px-3.5">
                        <span class="font-body text-label-sm text-light-inverse-on-surface/60 uppercase tracking-wider">Edit Konten Halaman</span>
                    </div>

                    @foreach ($navItems as $item)
                        @php
                            $isActive = $activeNav === $item['key'];
                        @endphp
                        <a
                            href="{{ $item['route'] }}"
                            @if ($isActive) aria-current="page" @endif
                            class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded font-body text-label-lg text-left transition-colors duration-state-change {{ $isActive ? 'bg-light-primary text-light-on-primary' : 'text-light-inverse-on-surface/85 hover:bg-light-on-primary/10' }}"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    @foreach ($upcomingItems as $item)
                        <span aria-disabled="true" class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded font-body text-label-lg text-light-inverse-on-surface/55 cursor-not-allowed">
                            <span class="inline-flex items-center gap-3">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </span>
                            <span class="font-body text-label-sm text-light-inverse-on-surface/50">Segera</span>
                        </span>
                    @endforeach

                    <div class="pt-3 pb-1.5 px-3.5">
                        <span class="font-body text-label-sm text-light-inverse-on-surface/60 uppercase tracking-wider">Layanan &amp; Pesan</span>
                    </div>

                    @php
                        $isInboxActive = $activeNav === 'pesan-masuk';
                    @endphp
                    <a
                        href="{{ route('admin.pesan-masuk.index') }}"
                        @if ($isInboxActive) aria-current="page" @endif
                        class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded font-body text-label-lg text-left transition-colors duration-state-change {{ $isInboxActive ? 'bg-light-primary text-light-on-primary' : 'text-light-inverse-on-surface/85 hover:bg-light-on-primary/10' }}"
                    >
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">inbox</span>
                            <span>Pesan Masuk</span>
                        </span>
                        <span id="sidebar-unread-badge" class="px-2 py-0.5 rounded-full {{ $isInboxActive ? 'bg-light-on-primary/20 text-light-on-primary' : 'bg-light-on-primary/15 text-light-inverse-on-surface' }} font-mono text-label-sm">{{ $unreadMessagesCount }}</span>
                    </a>

                    <div class="pt-3 pb-1.5 px-3.5">
                        <span class="font-body text-label-sm text-light-inverse-on-surface/60 uppercase tracking-wider">Tampilan Global</span>
                    </div>

                    @php
                        $isGlobalActive = $activeNav === 'header-footer';
                    @endphp
                    <a
                        href="{{ route('admin.header-footer.edit') }}"
                        @if ($isGlobalActive) aria-current="page" @endif
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded font-body text-label-lg text-left transition-colors duration-state-change {{ $isGlobalActive ? 'bg-light-primary text-light-on-primary' : 'text-light-inverse-on-surface/85 hover:bg-light-on-primary/10' }}"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">view_agenda</span>
                        <span>Header &amp; Footer</span>
                    </a>

                    <div class="lg:hidden pt-3 mt-2 border-t border-light-outline-variant/20 flex flex-col gap-2">
                        <a href="{{ route('home') }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded bg-light-on-primary/10 text-light-inverse-on-surface hover:bg-light-on-primary/20 transition-colors duration-state-change">
                            <span class="font-body text-label-lg">Lihat Situs Publik</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded border border-light-outline-variant/30 text-light-inverse-on-surface hover:bg-light-on-primary/10 transition-colors duration-state-change">
                                <span class="font-body text-label-lg">Keluar</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>

            <!-- Bottom Quick Link to Live Site & Logout -->
            <div class="hidden lg:flex flex-col gap-2.5 p-4 border-t border-light-outline-variant/20">
                <a href="{{ route('home') }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded bg-light-on-primary/10 text-light-inverse-on-surface hover:bg-light-on-primary/20 transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Lihat Situs Publik</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded border border-light-outline-variant/30 text-light-inverse-on-surface hover:bg-light-on-primary/10 transition-colors duration-state-change">
                        <span class="font-body text-label-lg">Keluar</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    </button>
                </form>
                <span class="font-body text-label-sm text-light-inverse-on-surface/65 px-1">CMS Laravel Tirta Kepri</span>
            </div>
        </aside>

        <!-- Main Workspace Area -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Admin Toolbar -->
            @if (isset($toolbar))
                {{ $toolbar }}
            @else
                <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 md:px-8 h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 flex-1 max-w-md">
                        <button id="sidebar-toggle-btn" type="button" aria-label="Tutup menu navigasi admin" aria-controls="admin-sidebar" aria-expanded="true" title="Buka/Tutup navigasi" class="hidden lg:inline-flex items-center justify-center p-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container transition-colors focus:outline-none focus:ring-2 focus:ring-light-primary/20 shrink-0">
                            <span id="sidebar-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">menu_open</span>
                        </button>
                        <div class="relative w-full">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                            <input id="admin-search-input" type="search" aria-label="{{ $searchAriaLabel }}" placeholder="{{ $searchPlaceholder }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low pl-10 pr-3.5 py-1.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @if ($isPublished)
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">{{ $resolvedStatusIcon }}</span>
                                <span class="font-body text-label-sm">{{ $resolvedStatusLabel }}</span>
                            </span>
                        @else
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-surface-variant text-light-primary">
                                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">{{ $resolvedStatusIcon }}</span>
                                <span class="font-body text-label-sm">{{ $resolvedStatusLabel }}</span>
                            </span>
                        @endif

                        <div class="flex items-center gap-2.5 pl-2 border-l border-light-outline-variant">
                            <div class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-label-sm">AH</div>
                            <div class="hidden md:flex flex-col">
                                <span class="font-body text-label-sm text-light-on-surface">{{ auth()->user()?->name ?? 'Admin Humas' }}</span>
                                <span class="font-body text-label-sm text-light-on-surface-variant">{{ auth()->user()?->username ?? 'tirtrskp' }}</span>
                            </div>
                        </div>
                    </div>
                </header>
            @endif

            @isset($banner)
                {{ $banner }}
            @endisset

            <!-- Main Editor Content -->
            <main class="flex-1 p-4 md:p-8 flex flex-col gap-8 max-w-[1280px] w-full mx-auto">

                @if ($pageTitle !== '')
                    <!-- Page Header -->
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <h1 class="font-headline text-headline-md text-light-on-surface">{{ $pageTitle }}</h1>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $pageDescription }}</p>
                        </div>
                        <a href="{{ $previewUrl }}" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                            <span>{{ $previewLabel }}</span>
                        </a>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-md border border-light-error bg-light-error-container text-light-on-error-container p-4 flex flex-col gap-1">
                        <span class="font-headline text-label-lg">Gagal menyimpan perubahan</span>
                        <ul class="list-disc pl-5 font-body text-body-md">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
