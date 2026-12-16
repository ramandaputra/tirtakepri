@props([
    'title' => 'Perusahaan Umum Daerah Air Minum Tirta Kepri',
    'activeNav' => 'beranda',
    'labLabel' => 'Uji Kualitas Air Lab',
])

@php
    $isHome = $activeNav === 'beranda';
    $homeBase = $isHome ? '' : route('home');
    $globalLayout = \App\Models\LandingContent::publishedDataFor('header-footer');
    $globalKontak = \App\Models\LandingContent::publishedDataFor('kontak');
    $globalHeader = $globalLayout['header'];
    $globalFooter = $globalLayout['footer'];
    $topBarTel = preg_replace('/[^0-9+]/', '', (string) $globalHeader['top_bar_kiri']) ?: '077121574';
    $topBarEmail = $globalKontak['saluran']['email']['value'] ?? 'perumda@tirtakepri.co.id';
    $footerTel = preg_replace('/[^0-9+]/', '', (string) $globalFooter['kantor']['telepon']) ?: '077121574';

    $routeMap = [
        'beranda' => $isHome ? '#beranda' : route('home').'#beranda',
        'profil' => route('profil'),
        'info-pelanggan' => route('info-pelanggan'),
        'berita' => route('berita'),
        'kontak' => route('kontak'),
    ];

    $navItems = [];
    foreach ($globalLayout['navbar'] as $navEntry) {
        if (! ($navEntry['visible'] ?? true)) {
            continue;
        }
        $key = $navEntry['key'];
        $navItems[] = [
            'key' => $key,
            'label' => $navEntry['label'],
            'href' => $routeMap[$key] ?? route('home'),
        ];
    }

    $footerNavLinks = array_map(
        fn (array $item): array => [
            'label' => $item['label'],
            'href' => \App\Support\LandingContentDefaults::resolveNavigationHref($item['tautan'], $isHome, $activeNav),
        ],
        $globalFooter['navigasi'],
    );

    $footerServiceLinks = array_map(
        fn (array $item): array => [
            'label' => $item['label'],
            'href' => \App\Support\LandingContentDefaults::resolveNavigationHref($item['tautan'], $isHome, $activeNav),
        ],
        $globalFooter['layanan'],
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="shortcut icon" type="image/png" href="/images/favicon.png">
    <link rel="apple-touch-icon" href="/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('reveal-init');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">

        <!-- Top Utility Bar -->
        <div class="bg-light-inverse-surface text-light-inverse-on-surface border-b border-light-outline-variant/20">
            <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-2 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-5">
                    <a href="tel:{{ $topBarTel }}" class="inline-flex items-center gap-1.5 text-label-sm font-body text-light-inverse-on-surface hover:text-light-inverse-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">call</span>
                        <span class="tabular-nums">{{ $globalHeader['top_bar_kiri'] }}</span>
                    </a>
                    <a href="mailto:{{ $topBarEmail }}" class="inline-flex items-center gap-1.5 text-label-sm font-body text-light-inverse-on-surface hover:text-light-inverse-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">mail</span>
                        <span>{{ $topBarEmail }}</span>
                    </a>
                </div>
                <div class="hidden sm:flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 text-label-sm font-body text-light-inverse-on-surface">
                        <span class="material-symbols-outlined text-body-lg text-brand-green" aria-hidden="true">schedule</span>
                        <span>{{ $globalHeader['top_bar_kanan'] }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Sticky Header & Tab Menu -->
        <header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant shadow-sm">
            <div class="max-w-[1200px] mx-auto px-4 md:px-6 h-20 flex items-center justify-between gap-4">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
                    <img src="{{ $globalHeader['logo'] }}" alt="Logo {{ $globalHeader['nama_instansi'] }} {{ $globalHeader['subjudul_brand'] }}" class="h-12 w-auto object-contain">
                    <div class="hidden sm:flex flex-col">
                        <span class="font-headline text-label-lg text-light-on-surface leading-tight">{{ $globalHeader['nama_instansi'] }}</span>
                        <span class="font-body text-label-sm text-light-primary">{{ $globalHeader['subjudul_brand'] }}</span>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                <nav aria-label="Menu Utama" class="hidden lg:flex items-center gap-1">
                    @foreach ($navItems as $item)
                        @php $isActive = $activeNav === $item['key']; @endphp
                        <a
                            href="{{ $item['href'] }}"
                            data-nav-tab="{{ $item['key'] }}"
                            @if ($isActive) aria-current="page" @endif
                            class="nav-tab px-3.5 py-2 rounded font-body text-label-lg transition-colors duration-state-change {{ $isActive ? 'text-light-primary bg-light-surface-container-low' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <!-- Header Primary Action + Mobile Menu Trigger -->
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ $globalHeader['cta_url'] ?? 'https://tirtakepri.co.id/tarif/' }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">calculate</span>
                        <span>{{ $globalHeader['cta_label'] }}</span>
                    </a>

                    <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <span id="mobile-menu-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Menu -->
            <div id="mobile-menu" hidden class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-4">
                <nav aria-label="Menu Mobile" class="flex flex-col gap-1">
                    @foreach ($navItems as $item)
                        @php $isActive = $activeNav === $item['key']; @endphp
                        <a
                            href="{{ $item['href'] }}"
                            @if ($isActive) aria-current="page" @endif
                            class="mobile-nav-link px-3 py-2.5 rounded font-body text-label-lg {{ $isActive ? 'text-light-primary bg-light-surface-container-low' : 'text-light-on-surface' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ $globalHeader['cta_url'] ?? 'https://tirtakepri.co.id/tarif/' }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">calculate</span>
                        <span>{{ $globalHeader['cta_label'] }}</span>
                    </a>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- 4-Column Corporate Footer -->
        <footer class="bg-light-inverse-surface text-light-inverse-on-surface pt-14 pb-8">
            <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-light-outline-variant/20">
                <!-- Column 1: Brand -->
                <div class="flex flex-col gap-4" data-reveal="up" data-reveal-delay="0">
                    <div class="bg-light-surface-container-lowest rounded p-2.5 self-start">
                        <img src="{{ $globalHeader['logo'] }}" alt="{{ $globalHeader['subjudul_brand'] }}" class="h-10 w-auto object-contain">
                    </div>
                    <p class="font-body text-body-md text-light-inverse-on-surface/85">
                        {{ $globalFooter['deskripsi'] }}
                    </p>
                </div>

                <!-- Column 2: Menu Utama -->
                <div class="flex flex-col gap-3" data-reveal="up" data-reveal-delay="80">
                    <h4 class="font-headline text-title-md text-light-on-primary">Navigasi</h4>
                    <ul class="flex flex-col gap-2">
                        @foreach ($footerNavLinks as $link)
                            <li>
                                <a href="{{ $link['href'] }}" class="font-body text-body-md text-light-inverse-on-surface/85 hover:text-light-inverse-primary">
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Column 3: Layanan Pelanggan -->
                <div class="flex flex-col gap-3" data-reveal="up" data-reveal-delay="160">
                    <h4 class="font-headline text-title-md text-light-on-primary">Layanan Pelanggan</h4>
                    <ul class="flex flex-col gap-2">
                        @foreach ($footerServiceLinks as $link)
                            <li><a href="{{ $link['href'] }}" class="font-body text-body-md text-light-inverse-on-surface/85 hover:text-light-inverse-primary">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Column 4: Alamat -->
                <div class="flex flex-col gap-3" data-reveal="up" data-reveal-delay="240">
                    <h4 class="font-headline text-title-md text-light-on-primary">Kantor Pusat</h4>
                    <p class="font-body text-body-md text-light-inverse-on-surface/85 text-balance">
                        {{ $globalFooter['kantor']['alamat'] }}
                    </p>
                    <a href="tel:{{ $footerTel }}" class="font-mono text-mono-md text-light-inverse-primary tabular-nums hover:underline">
                        {{ $globalFooter['kantor']['telepon'] }}
                    </a>
                    <a href="{{ $globalFooter['kantor']['peta_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-body text-label-sm text-light-inverse-on-surface/85 hover:text-light-inverse-primary">
                        <span>Lihat Peta Lokasi</span>
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
                    </a>
                    <div class="flex flex-wrap items-center gap-3 pt-1 font-body text-label-sm text-light-inverse-on-surface/80">
                        <a href="https://www.instagram.com/tirtakepri" target="_blank" rel="noopener noreferrer" class="hover:text-light-inverse-primary transition-colors">Instagram</a>
                        <span aria-hidden="true">&middot;</span>
                        <a href="https://www.facebook.com/pdamtirtakepri" target="_blank" rel="noopener noreferrer" class="hover:text-light-inverse-primary transition-colors">Facebook</a>
                        <span aria-hidden="true">&middot;</span>
                        <a href="https://twitter.com/tirtakepri" target="_blank" rel="noopener noreferrer" class="hover:text-light-inverse-primary transition-colors">X / Twitter</a>
                    </div>
                </div>
            </div>

            <div class="max-w-[1200px] mx-auto px-4 md:px-6 pt-6 flex flex-wrap items-center justify-between gap-4">
                <p class="font-body text-label-sm text-light-inverse-on-surface/75">
                    {{ $globalFooter['hak_cipta'] }}
                </p>
                <p class="font-body text-label-sm text-light-inverse-on-surface/75">
                    Budaya Bersih &amp; Melayani
                </p>
            </div>
        </footer>

    </div>

    <!-- Modal Pemberitahuan Pendaftaran Pasang Baru -->
    <div
        id="pasang-baru-modal"
        data-site-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="pasang-baru-modal-title"
        aria-describedby="pasang-baru-modal-desc"
        hidden
        class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-light-inverse-surface/60"
    >
        <div data-modal-panel class="w-full max-w-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 md:p-7 flex flex-col gap-5">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
                    </div>
                    <h2 id="pasang-baru-modal-title" class="font-headline text-headline-sm text-light-on-surface">
                        Pendaftaran Pasang Baru
                    </h2>
                </div>
                <button
                    type="button"
                    data-modal-close="pasang-baru-modal"
                    aria-label="Tutup pemberitahuan"
                    class="p-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <p id="pasang-baru-modal-desc" class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Mohon maaf, saat ini ajukan pasang baru belum tersedia secara online, harap mendatangi Kantor Pusat Perumda Air Minum Tirta Kepri di Jl. M.T. Haryono Km. 3 Tanjungpinang, atau unit cabang terdekat.
            </p>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-light-outline-variant">
                <a
                    href="{{ route('kontak') }}"
                    class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors"
                >
                    Lihat Alamat Kantor
                </a>
                <button
                    type="button"
                    data-modal-close="pasang-baru-modal"
                    class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Detail Wilayah Terdampak -->
    <div
        id="advisory-detail-modal"
        data-site-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="advisory-detail-modal-title"
        hidden
        class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-light-inverse-surface/60"
    >
        <div data-modal-panel class="w-full max-w-2xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 md:p-7 flex flex-col gap-4 max-h-[85vh]">
            <div class="flex items-start justify-between gap-4 pb-3 border-b border-light-outline-variant shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    </div>
                    <div>
                        <h2 id="advisory-detail-modal-title" class="font-headline text-headline-sm text-light-on-surface">
                            Detail Wilayah Terdampak
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Daftar area terdampak gangguan distribusi air minum
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    data-modal-close="advisory-detail-modal"
                    aria-label="Tutup daftar wilayah terdampak"
                    class="p-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <div id="advisory-detail-modal-body" class="overflow-y-auto pr-1"></div>

            <div class="flex items-center justify-end pt-3 border-t border-light-outline-variant shrink-0">
                <button
                    type="button"
                    data-modal-close="advisory-detail-modal"
                    class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</body>
</html>
