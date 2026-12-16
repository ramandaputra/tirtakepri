@php
    $content = $content ?? \App\Models\LandingContent::publishedBerandaData();
    $hero = $content['hero'];
    $quickServices = $content['quick_services'];
    $infoPelanggan = $content['info_pelanggan'];
    $profil = $content['profil'];
    $waduk = $content['waduk'];
    $mitra = $content['mitra'];
    $kontakSection = \App\Models\LandingContent::publishedDataFor('kontak');
    $latestArticles = \App\Models\Article::publishedList()->take(3)->values();

    $advisoryBadgeClasses = [
        'Pemeliharaan' => 'text-light-tertiary',
        'Gangguan' => 'text-light-error',
        'Normal' => 'text-light-secondary',
        'Info' => 'text-light-primary',
    ];

    $wadukStatusClasses = [
        'Normal' => 'text-light-secondary',
        'Siaga' => 'text-light-tertiary',
        'Kritis' => 'text-light-error',
    ];
@endphp

<x-layouts.public
    title="Beranda — Perusahaan Umum Daerah Air Minum Tirta Kepri"
    active-nav="beranda"
    lab-label="Info Tinggi Muka Air"
>

    <!-- SECTION 1: BERANDA (Full-Width Hero Banner) -->
    <section id="beranda" class="relative bg-light-inverse-surface overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ $hero['image'] }}" alt="Instalasi Pengolahan Air Bersih Perumda Air Minum Tirta Kepri" class="w-full h-full object-cover object-right md:object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-light-inverse-surface/95 via-light-inverse-surface/80 to-light-inverse-surface/45"></div>
        </div>

        <div class="relative max-w-[1200px] mx-auto px-4 md:px-6 pt-16 pb-28 md:pt-24 md:pb-36">
            <div class="max-w-2xl flex flex-col gap-6" data-reveal="up">
                <span class="self-start inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-light-secondary text-light-on-secondary">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">verified</span>
                    <span class="font-body text-label-sm">{{ $hero['badge'] }}</span>
                </span>

                <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                    {{ $hero['headline'] }}
                </h1>

                <p class="font-body text-body-lg text-light-inverse-on-surface max-w-prose text-pretty">
                    {{ $hero['subheadline'] }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#info-pelanggan" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>{{ $hero['cta_1'] }}</span>
                    </a>
                    <button
                        type="button"
                        data-pasang-baru-trigger
                        aria-haspopup="dialog"
                        aria-controls="pasang-baru-modal"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                    >
                        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">add_home</span>
                        <span>{{ $hero['cta_2'] }}</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Overlapping 4-Column Quick-Service Icon Boxes -->
    <section aria-label="Layanan Cepat Pelanggan" class="relative z-20 max-w-[1200px] mx-auto px-4 md:px-6 -mt-14 md:-mt-16 pb-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 auto-rows-fr items-stretch">
            @foreach ($quickServices as $service)
                @php
                    $href = '#'.($service['href_type'] ?? 'info-pelanggan');
                    $iconColor = $service['color'] ?? 'text-light-primary';
                @endphp
                <a href="{{ $href }}" data-reveal="up" data-reveal-delay="{{ $loop->index * 80 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-3 hover:border-light-primary transition-colors duration-state-change">
                    <div class="w-12 h-12 rounded bg-light-surface-container-low {{ $iconColor }} flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $service['icon'] ?? 'water' }}</span>
                    </div>
                    <h2 class="font-headline text-title-md text-light-on-surface">{{ $service['title'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $service['description'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- SECTION 2: PROFIL PERUSAHAAN -->
    <section id="profil" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6" data-reveal="left">
                <div class="rounded-md overflow-hidden border border-light-outline-variant shadow-sm">
                    <img src="{{ $profil['image'] }}" alt="Waduk dan Sumber Air Baku Perumda Air Minum Tirta Kepri" class="w-full h-80 md:h-96 object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-5" data-reveal="right" data-reveal-delay="80">
                <span class="font-body text-label-sm text-light-secondary">Profil Perusahaan</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                    {{ $profil['judul'] }}
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    {{ $profil['isi'] }}
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    {{ $profil['isi_sekunder'] }}
                </p>

                <!-- 3 Key Metrics -->
                <div class="pt-4 border-t border-light-outline-variant flex flex-col gap-3">
                    <p class="font-body text-label-lg text-light-on-surface">
                        Kami memiliki pelanggan aktif di 3 wilayah Pulau Bintan
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($profil['metrics'] as $index => $metric)
                            <div class="flex flex-col gap-1">
                                <span class="font-headline text-headline-md {{ $index === 1 ? 'text-light-secondary' : 'text-light-primary' }} tabular-nums" data-countup data-countup-delay="{{ 140 + ($index * 90) }}">{{ $metric['value'] }}</span>
                                <span class="font-body text-label-sm text-light-on-surface-variant">{{ $metric['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: TINGGI MUKA AIR 4 WADUK -->
    <section id="lab" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 flex flex-col gap-5 order-2 lg:order-1" data-reveal="left">
                <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">water</span>
                    <span class="font-body text-label-sm">{{ $waduk['badge'] }}</span>
                </span>

                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                    {{ $waduk['judul'] }}
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    {{ $waduk['deskripsi'] }}
                </p>

                <!-- 4 Reservoir Water Level Summary Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 auto-rows-fr items-stretch">
                    @foreach ($waduk['items'] as $item)
                        @php
                            $tmaStatusColor = $wadukStatusClasses[$item['status']] ?? 'text-light-secondary';
                            $tmaKey = $item['key'] ?? \Illuminate\Support\Str::slug((string) $item['nama']);
                        @endphp
                        <div class="h-full bg-light-surface-container-low border border-light-outline-variant rounded p-4 flex flex-col justify-between gap-2" data-reveal="up" data-reveal-delay="{{ $loop->index * 70 }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-body text-label-lg text-light-on-surface">{{ $item['nama'] }}</span>
                                <span class="font-body text-label-sm {{ $tmaStatusColor }}" data-tma-status="{{ $tmaKey }}">{{ $item['status'] }}</span>
                            </div>
                            <span class="font-mono text-headline-sm text-light-primary tabular-nums" data-countup data-countup-delay="{{ 100 + ($loop->index * 70) }}" data-tma-value="{{ $tmaKey }}">{{ $item['tinggi_muka_air'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 4 Reservoir Photos Grid -->
            <div class="lg:col-span-6 order-1 lg:order-2 grid grid-cols-2 gap-4 auto-rows-fr items-stretch">
                @foreach ($waduk['items'] as $item)
                    @php
                        $tmaKey = $item['key'] ?? \Illuminate\Support\Str::slug((string) $item['nama']);
                    @endphp
                    <figure class="h-full rounded-md overflow-hidden border border-light-outline-variant shadow-sm bg-light-surface-container-low flex flex-col" data-reveal="right" data-reveal-delay="{{ $loop->index * 90 }}">
                        <img src="{{ $item['image'] }}" alt="Foto {{ $item['nama'] }}" class="w-full h-36 sm:h-44 object-cover">
                        <figcaption class="px-3 py-2 flex items-center justify-between gap-2 border-t border-light-outline-variant">
                            <span class="font-body text-label-sm text-light-on-surface truncate">{{ $item['nama'] }}</span>
                            <span class="font-mono text-label-sm text-light-primary tabular-nums shrink-0" data-countup data-countup-delay="{{ 140 + ($loop->index * 90) }}" data-tma-value="{{ $tmaKey }}">{{ $item['tinggi_muka_air'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 4: INFO PELANGGAN (Interactive Bill Check + Service Advisories) -->
    <section id="info-pelanggan" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-2xl mb-10" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">Info Pelanggan</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                    Layanan Tagihan &amp; Informasi Distribusi
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    Masukkan nomor sambungan (9 atau 5 digit terakhir) untuk mengecek tagihan pascabayar serta memantau jadwal distribusi air terkini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                <!-- Interactive Bill Checker Widget -->
                <div class="h-full" data-reveal="left">
                    <x-bill-checker
                        :periode="$infoPelanggan['periode']"
                        heading-tag="h3"
                        icon="water_damage"
                    />
                </div>

                <!-- Info Gangguan & Jadwal Distribusi -->
                <div class="h-full flex flex-col" data-reveal="right" data-reveal-delay="100">
                    @php
                        $hasActiveDisruption = collect($infoPelanggan['advisories'])->contains(
                            fn (array $item): bool => in_array($item['status'] ?? '', ['Pemeliharaan', 'Gangguan'], true)
                        );
                    @endphp
                    <div class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col justify-between gap-5">
                        <div class="flex flex-col gap-5">
                            <div class="flex items-center gap-3 pb-4 border-b border-light-outline-variant">
                                <div class="w-10 h-10 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications_active</span>
                                </div>
                                <div>
                                    <h3 class="font-headline text-headline-sm text-light-on-surface text-balance">Info Gangguan &amp; Giliran Air</h3>
                                    <p class="font-body text-body-md text-light-on-surface-variant">
                                        Status distribusi &amp; pengaliran wilayah layanan Tirta Kepri
                                    </p>
                                </div>
                            </div>

                            @if (! $hasActiveDisruption)
                                <div class="rounded bg-light-surface-container-low border border-light-outline-variant px-4 py-3 flex items-start gap-2.5">
                                    <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                    <p class="font-body text-body-md text-light-on-surface">
                                        Saat ini belum ada gangguan maupun jadwal giliran air di seluruh wilayah layanan.
                                    </p>
                                </div>
                            @endif
                        </div>

                        @php
                            $advisories = array_values($infoPelanggan['advisories']);
                            $isDetailed = static fn (array $item): bool => str_contains((string) ($item['keterangan'] ?? ''), "\n") || mb_strlen((string) ($item['keterangan'] ?? '')) > 180;
                            $hasMultiLineAdvisory = collect($advisories)->contains($isDetailed);
                        @endphp
                        <div class="grid grid-cols-1 {{ $hasMultiLineAdvisory ? 'sm:grid-cols-2' : '' }} gap-4 items-start">
                            @foreach ($advisories as $advisory)
                                @php
                                    $isWide = $hasMultiLineAdvisory && $isDetailed($advisory);
                                    $statusColor = $advisoryBadgeClasses[$advisory['status']] ?? 'text-light-primary';
                                @endphp
                                <div class="{{ $isWide ? 'sm:col-span-2 pb-4 border-b border-light-outline-variant' : ($hasMultiLineAdvisory ? '' : 'pb-3.5 border-b border-light-outline-variant last:pb-0 last:border-b-0') }} flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-body text-label-lg text-light-on-surface">{{ $advisory['wilayah'] }}</span>
                                        <span class="font-body text-label-sm {{ $statusColor }}">{{ $advisory['status'] }}</span>
                                    </div>
                                    <x-advisory-details :text="$advisory['keterangan']" :title="$advisory['wilayah']" :columns="$isWide ? 2 : 1" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 5: BERITA & PENGUMUMAN -->
    <section id="berita" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10" data-reveal="up">
                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm text-light-primary">Berita &amp; Pengumuman</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Kabar Terbaru Tirta Kepri</h2>
                </div>
                <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 font-body text-label-lg text-light-primary hover:underline">
                    <span>Lihat Semua Arsip</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr items-stretch">
                @foreach ($latestArticles as $post)
                    <article data-reveal="up" data-reveal-delay="{{ $loop->index * 90 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden flex flex-col">
                        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full {{ $post->categoryPillClasses() }} font-body text-label-sm">{{ $post->categoryPillLabel() }}</span>
                                    <span class="font-body text-label-sm text-light-on-surface-variant">{{ $post->displayDate() }}</span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $post->title }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $post->excerpt }}</p>
                            </div>
                            <a href="{{ route('berita.show', ['slug' => $post->slug]) }}" class="inline-flex items-center gap-1 font-body text-label-lg text-light-primary hover:underline">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">chevron_right</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 6: MITRA KAMI SLIDESHOW -->
    <section id="mitra" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10" data-reveal="up">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <span class="font-body text-label-sm text-light-primary">{{ $mitra['badge'] }}</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">{{ $mitra['judul'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        {{ $mitra['deskripsi'] }}
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        id="mitra-prev-btn"
                        type="button"
                        aria-label="Mitra sebelumnya"
                        class="w-11 h-11 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:border-light-primary hover:text-light-primary inline-flex items-center justify-center transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    </button>
                    <button
                        id="mitra-next-btn"
                        type="button"
                        aria-label="Mitra berikutnya"
                        class="w-11 h-11 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:border-light-primary hover:text-light-primary inline-flex items-center justify-center transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>

            <div
                id="mitra-carousel"
                role="region"
                aria-roledescription="carousel"
                aria-label="Daftar Mitra Resmi Tirta Kepri"
                data-reveal="up"
                data-reveal-delay="80"
                class="flex flex-col gap-6"
            >
                <div id="mitra-viewport" class="overflow-hidden">
                    <div id="mitra-track" class="flex gap-4 transition-transform duration-500 ease-out">
                        @foreach ($mitra['items'] as $partner)
                            <div class="mitra-slide shrink-0 w-[calc((100%-16px)/2)] sm:w-[calc((100%-32px)/3)] lg:w-[calc((100%-48px)/4)]">
                                <div class="h-28 sm:h-32 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-4 sm:p-5 flex items-center justify-center hover:border-light-primary transition-colors duration-state-change">
                                    <img
                                        src="{{ $partner['image'] }}"
                                        alt="Logo Mitra {{ $partner['nama'] }}"
                                        title="{{ $partner['nama'] }}"
                                        loading="lazy"
                                        class="max-h-16 sm:max-h-20 w-auto max-w-full object-contain"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="mitra-dots" class="flex items-center justify-center gap-1" role="tablist" aria-label="Pilih slide mitra"></div>
            </div>
        </div>
    </section>

    <!-- SECTION 7: KONTAK & PENGADUAN -->
    <section id="kontak" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            <!-- Contact Info Column -->
            <div class="h-full flex flex-col gap-6" data-reveal="left">
                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm text-light-primary">Kontak Kami</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Pusat Layanan &amp; Pengaduan Pelanggan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Hubungi kantor pusat atau sampaikan laporan gangguan distribusi air bersih melalui formulir di samping.
                    </p>
                </div>

                <div class="flex-1 bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-light-primary mt-0.5" aria-hidden="true">location_on</span>
                        <div>
                            <span class="font-body text-label-lg text-light-on-surface">Kantor Pusat</span>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $kontakSection['kantor_pusat']['alamat'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-light-primary mt-0.5" aria-hidden="true">support_agent</span>
                        <div>
                            <span class="font-body text-label-lg text-light-on-surface">Telepon &amp; WhatsApp Pengaduan</span>
                            @php
                                $landingCallTel = preg_replace('/[^0-9+]/', '', (string) $kontakSection['saluran']['call_center']['value']) ?: '077121574';
                                $landingWaDigits = preg_replace('/[^0-9]/', '', (string) $kontakSection['saluran']['whatsapp']['value']) ?: '6281270182886';
                                $landingWaHref = str_starts_with($landingWaDigits, '0') ? '62'.substr($landingWaDigits, 1) : $landingWaDigits;
                            @endphp
                            <p class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                <a href="tel:{{ $landingCallTel }}" class="hover:text-light-primary transition-colors">{{ $kontakSection['saluran']['call_center']['value'] }}</a>
                                <span aria-hidden="true"> / </span>
                                <a href="https://wa.me/{{ $landingWaHref }}" target="_blank" rel="noopener noreferrer" class="hover:text-light-secondary transition-colors">{{ $kontakSection['saluran']['whatsapp']['value'] }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-light-primary mt-0.5" aria-hidden="true">mail</span>
                        <div>
                            <span class="font-body text-label-lg text-light-on-surface">Email Resmi</span>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                <a href="mailto:{{ $kontakSection['saluran']['email']['value'] }}" class="hover:text-light-primary transition-colors">{{ $kontakSection['saluran']['email']['value'] }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact / Complaint Form -->
            <div data-reveal="right" data-reveal-delay="100" class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col justify-between">
                <h3 class="font-headline text-headline-sm text-light-on-surface mb-6">Kirim Pesan atau Laporan</h3>
                <form id="contact-form" method="POST" action="{{ route('contact-messages.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <input type="hidden" name="source" value="beranda">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nama Lengkap</span>
                        <input name="sender_name" type="text" required placeholder="Masukkan nama Anda" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nomor Pelanggan (Opsional)</span>
                        <input name="customer_number" type="text" placeholder="Contoh: 0104-002891" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Jenis Keperluan</span>
                        <select name="category" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <option>Pengaduan Gangguan / Kebocoran Pipa</option>
                            <option>Pendaftaran Pasang Baru</option>
                            <option>Permintaan Uji Sampel Laboratorium</option>
                            <option>Informasi Tagihan &amp; Tarif</option>
                        </select>
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Pesan / Detail Lokasi</span>
                        <textarea name="message" rows="3" required placeholder="Tuliskan detail lokasi atau pertanyaan Anda..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"></textarea>
                    </label>

                    <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-4 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                            <span>Kirim Laporan</span>
                        </button>
                        <span id="contact-feedback" @if (! session('contact_status')) hidden @endif class="font-body text-label-sm text-light-secondary">
                            {{ session('contact_status', 'Terima kasih, laporan Anda telah tercatat oleh tim layanan Tirta Kepri.') }}
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </section>

</x-layouts.public>
