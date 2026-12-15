@php
    $content = $content ?? \App\Models\LandingContent::publishedBerandaData();
    $hero = $content['hero'];
    $quickServices = $content['quick_services'];
    $infoPelanggan = $content['info_pelanggan'];
    $profil = $content['profil'];
    $waduk = $content['waduk'];
    $kontakSection = \App\Models\LandingContent::publishedDataFor('kontak');
    $latestArticles = \App\Models\Article::publishedList()->take(3)->values();

    $advisoryBadgeClasses = [
        'Pemeliharaan' => 'text-light-tertiary',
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
            <img src="{{ $hero['image'] }}" alt="Instalasi Pengolahan Air Bersih Perumda Air Minum Tirta Kepri" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-light-inverse-surface/95 via-light-inverse-surface/80 to-light-inverse-surface/45"></div>
        </div>

        <div class="relative max-w-[1200px] mx-auto px-4 md:px-6 pt-16 pb-28 md:pt-24 md:pb-36">
            <div class="max-w-2xl flex flex-col gap-6">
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
                    <a href="#kontak" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">add_home</span>
                        <span>{{ $hero['cta_2'] }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Overlapping 4-Column Quick-Service Icon Boxes -->
    <section aria-label="Layanan Cepat Pelanggan" class="relative z-20 max-w-[1200px] mx-auto px-4 md:px-6 -mt-14 md:-mt-16 pb-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
            @foreach ($quickServices as $service)
                @php
                    $href = '#'.($service['href_type'] ?? 'info-pelanggan');
                    $iconColor = $service['color'] ?? 'text-light-primary';
                @endphp
                <a href="{{ $href }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-3 hover:border-light-primary transition-colors duration-state-change">
                    <div class="w-12 h-12 rounded bg-light-surface-container-low {{ $iconColor }} flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $service['icon'] ?? 'water' }}</span>
                    </div>
                    <h2 class="font-headline text-title-md text-light-on-surface">{{ $service['title'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $service['description'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- SECTION 2: INFO PELANGGAN (Interactive Bill Check + Service Advisories) -->
    <section id="info-pelanggan" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="flex flex-col gap-2 max-w-xl">
                    <span class="font-body text-label-sm text-light-primary">Info Pelanggan</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Layanan Tagihan &amp; Informasi Distribusi</h2>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                    Masukkan nomor sambungan pelanggan untuk melihat rincian tagihan bulan berjalan serta jadwal pemeliharaan jaringan.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Interactive Bill Checker Widget -->
                <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-6">
                    <div class="flex items-center justify-between gap-4 border-b border-light-outline-variant pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">water_damage</span>
                            </div>
                            <div>
                                <h3 class="font-headline text-headline-sm text-light-on-surface">Cek Tagihan Air</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">Periode {{ $infoPelanggan['periode'] }}</p>
                            </div>
                        </div>
                    </div>

                    <form id="bill-check-form" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-4">
                        <label class="flex-1 flex flex-col gap-1.5">
                            <span class="font-body text-label-lg text-light-on-surface">Nomor Sambungan / ID Pelanggan</span>
                            <input id="customer-id-input" type="text" value="0104-002891" placeholder="Contoh: 0104-002891" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </label>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                            <span>Periksa Tagihan</span>
                        </button>
                    </form>

                    <!-- Sample Result Panel -->
                    <div id="bill-result-panel" class="rounded bg-light-surface-container-low border border-light-outline-variant p-5 flex flex-col gap-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-body text-label-sm text-light-on-surface-variant">Nama Pelanggan</span>
                                <p id="bill-customer-name" class="font-headline text-title-md text-light-on-surface">Hendra Wijaya — Golongan R2 (Rumah Tangga)</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                <span class="font-body text-label-sm">Siap Dibayar</span>
                            </span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-light-outline-variant">
                            <div>
                                <span class="font-body text-label-sm text-light-on-surface-variant">ID Pelanggan</span>
                                <p id="bill-customer-id" class="font-mono text-mono-md text-light-on-surface tabular-nums">0104-002891</p>
                            </div>
                            <div>
                                <span class="font-body text-label-sm text-light-on-surface-variant">Stand Meter</span>
                                <p class="font-mono text-mono-md text-light-on-surface tabular-nums">1.418 - 1.440</p>
                            </div>
                            <div>
                                <span class="font-body text-label-sm text-light-on-surface-variant">Pemakaian</span>
                                <p class="font-mono text-mono-md text-light-on-surface tabular-nums">22 m³</p>
                            </div>
                            <div>
                                <span class="font-body text-label-sm text-light-on-surface-variant">Total Tagihan</span>
                                <p class="font-mono text-mono-md text-light-primary tabular-nums">Rp 125.400</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Gangguan & Jadwal Distribusi -->
                <div class="lg:col-span-5 flex flex-col gap-4">
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-headline text-headline-sm text-light-on-surface text-balance">Info Gangguan &amp; Giliran Air</h3>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary shrink-0">
                                <span class="font-body text-label-sm">Terkini</span>
                            </span>
                        </div>

                        <div class="flex flex-col divide-y divide-light-outline-variant">
                            @foreach ($infoPelanggan['advisories'] as $advisory)
                                @php
                                    $statusColor = $advisoryBadgeClasses[$advisory['status']] ?? 'text-light-primary';
                                @endphp
                                <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col gap-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-body text-label-lg text-light-on-surface">{{ $advisory['wilayah'] }}</span>
                                        <span class="font-body text-label-sm {{ $statusColor }}">{{ $advisory['status'] }}</span>
                                    </div>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $advisory['keterangan'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: PROFIL PERUSAHAAN -->
    <section id="profil" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
                <div class="rounded-md overflow-hidden border border-light-outline-variant shadow-sm">
                    <img src="{{ $profil['image'] }}" alt="Waduk dan Sumber Air Baku Perumda Air Minum Tirta Kepri" class="w-full h-80 md:h-96 object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-5">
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
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-light-outline-variant">
                    @foreach ($profil['metrics'] as $index => $metric)
                        <div class="flex flex-col gap-1">
                            <span class="font-headline text-headline-md {{ $index === 1 ? 'text-light-secondary' : 'text-light-primary' }} tabular-nums">{{ $metric['value'] }}</span>
                            <span class="font-body text-label-sm text-light-on-surface-variant">{{ $metric['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: TINGGI MUKA AIR 4 WADUK -->
    <section id="lab" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 flex flex-col gap-5 order-2 lg:order-1">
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
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    @foreach ($waduk['items'] as $item)
                        @php
                            $tmaStatusColor = $wadukStatusClasses[$item['status']] ?? 'text-light-secondary';
                        @endphp
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-4 flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-body text-label-lg text-light-on-surface">{{ $item['nama'] }}</span>
                                <span class="font-body text-label-sm {{ $tmaStatusColor }}">{{ $item['status'] }}</span>
                            </div>
                            <span class="font-mono text-headline-sm text-light-primary tabular-nums">{{ $item['tinggi_muka_air'] }}</span>
                            <span class="font-body text-label-sm text-light-on-surface-variant">{{ $item['lokasi'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">
                    <a href="{{ route('info-pelanggan') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-secondary text-light-on-secondary font-body text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">water_drop</span>
                        <span>Pantau Status Waduk</span>
                    </a>
                </div>
            </div>

            <!-- 4 Reservoir Photos Grid -->
            <div class="lg:col-span-6 order-1 lg:order-2 grid grid-cols-2 gap-4">
                @foreach ($waduk['items'] as $item)
                    <figure class="rounded-md overflow-hidden border border-light-outline-variant shadow-sm bg-light-surface-container-lowest flex flex-col">
                        <img src="{{ $item['image'] }}" alt="Foto {{ $item['nama'] }} di {{ $item['lokasi'] }}" class="w-full h-36 sm:h-44 object-cover">
                        <figcaption class="px-3 py-2 flex items-center justify-between gap-2 border-t border-light-outline-variant">
                            <span class="font-body text-label-sm text-light-on-surface truncate">{{ $item['nama'] }}</span>
                            <span class="font-mono text-label-sm text-light-primary tabular-nums shrink-0">{{ $item['tinggi_muka_air'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 5: BERITA & PENGUMUMAN -->
    <section id="berita" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm text-light-primary">Berita &amp; Pengumuman</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Kabar Terbaru Tirta Kepri</h2>
                </div>
                <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 font-body text-label-lg text-light-primary hover:underline">
                    <span>Lihat Semua Arsip</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($latestArticles as $post)
                    <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden flex flex-col">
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

    <!-- SECTION 6: KONTAK & PENGADUAN -->
    <section id="kontak" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Contact Info Column -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm text-light-primary">Kontak Kami</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Pusat Layanan &amp; Pengaduan Pelanggan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Hubungi kantor pusat atau sampaikan laporan gangguan distribusi air bersih melalui formulir di samping.
                    </p>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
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
                            <span class="font-body text-label-lg text-light-on-surface">Call Center &amp; WhatsApp Pengaduan</span>
                            <p class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $kontakSection['saluran']['call_center']['value'] }} / {{ $kontakSection['saluran']['whatsapp']['value'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-light-primary mt-0.5" aria-hidden="true">mail</span>
                        <div>
                            <span class="font-body text-label-lg text-light-on-surface">Email Resmi</span>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $kontakSection['saluran']['email']['value'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact / Complaint Form -->
            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8">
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
