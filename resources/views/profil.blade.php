@php
    $content = $content ?? \App\Models\LandingContent::publishedDataFor('profil');
    $identitas = $content['identitas'];
    $visiMisi = $content['visi_misi'];
    $direksi = $content['direksi'];
    $infrastruktur = $content['infrastruktur'];
    $bidangCards = $direksi['bidang'];
@endphp

<x-layouts.public
    title="Profil — Perusahaan Umum Daerah Air Minum Tirta Kepri"
    active-nav="profil"
    lab-label="Info Waduk Tadah Hujan"
>

    <!-- Page Header Banner -->
    <section id="profil-perusahaan" class="bg-light-inverse-surface text-light-inverse-on-surface py-14 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-4" data-reveal="up">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-label-sm text-light-inverse-on-surface/80">
                <a href="{{ route('home') }}" class="hover:text-light-inverse-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-label-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-inverse-primary">Profil Perusahaan</span>
            </nav>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
                Profil Perumda Air Minum Tirta Kepri
            </h1>

            <p class="font-body text-body-lg text-light-inverse-on-surface/90 max-w-prose text-pretty">
                Mengenal sejarah, visi, misi, tata kelola organisasi, serta infrastruktur penyediaan air minum bersih di Provinsi Kepulauan Riau.
            </p>
        </div>
    </section>

    <!-- SECTION 1: SEJARAH & IDENTITAS PERUSAHAAN -->
    <section class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6" data-reveal="left">
                <div class="rounded-md overflow-hidden border border-light-outline-variant shadow-sm">
                    <img src="{{ $identitas['image'] }}" alt="Gedung Kantor Pusat Perumda Air Minum Tirta Kepri" class="w-full h-80 md:h-96 object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-5" data-reveal="right" data-reveal-delay="80">
                <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-surface-variant text-light-primary">
                    <span class="font-body text-label-sm">Tentang Kami</span>
                </span>

                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                    {{ $identitas['judul'] }}
                </h2>

                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    {{ $identitas['deskripsi'] }}
                </p>

                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    {{ $identitas['deskripsi_sekunder'] }}
                </p>

                <!-- Key Institutional Facts -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-light-outline-variant">
                    <div class="flex flex-col gap-1">
                        <span class="font-headline text-headline-md text-light-primary tabular-nums" data-countup data-countup-delay="120">{{ $identitas['tahun_berdiri'] }}</span>
                        <span class="font-body text-label-sm text-light-on-surface-variant">Tahun Berdiri</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-headline text-headline-md text-light-secondary tabular-nums" data-countup data-countup-delay="210">{{ $identitas['pelanggan_aktif'] }}</span>
                        <span class="font-body text-label-sm text-light-on-surface-variant">Pelanggan Aktif</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-headline text-headline-md text-light-primary tabular-nums" data-countup data-countup-delay="300">{{ $identitas['kapasitas_produksi'] }}</span>
                        <span class="font-body text-label-sm text-light-on-surface-variant">Kapasitas Produksi</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: VISI & MISI (2-Column Tonal Cards) -->
    <section class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-xl mb-10" data-reveal="up">
                <span class="font-body text-label-sm text-light-secondary">Arah &amp; Komitmen</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Visi &amp; Misi Perusahaan</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Visi Card -->
                <article data-reveal="left" data-reveal-delay="60" class="h-full bg-light-primary text-light-on-primary rounded-md shadow-sm p-8 flex flex-col justify-between gap-6">
                    <div class="flex flex-col gap-4">
                        <div class="w-12 h-12 rounded bg-light-on-primary/15 text-light-on-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">visibility</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-light-on-primary">Visi</h3>
                        <p class="font-body text-body-lg text-light-on-primary/95 text-pretty">
                            “{{ trim($visiMisi['visi'], '“”"') }}”
                        </p>
                    </div>
                    <span class="font-body text-label-sm text-light-on-primary/80">Budaya Bersih &amp; Melayani</span>
                </article>

                <!-- Misi Card -->
                <article data-reveal="right" data-reveal-delay="120" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-8 flex flex-col gap-5">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded bg-light-surface-container-low text-light-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">flag</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-light-on-surface">Misi Perusahaan</h3>
                    </div>

                    <ul class="flex flex-col gap-3.5">
                        @foreach ($visiMisi['misi'] as $misiItem)
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-title-md text-light-secondary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-lg text-light-on-surface-variant">{{ $misiItem }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 3: JAJARAN DIREKSI & STRUKTUR ORGANISASI -->
    <section class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-xl mb-10" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">Kepemimpinan</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Direksi &amp; Bidang Operasional</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start lg:items-stretch">
                <!-- Direktur Utama Spotlight -->
                <article data-reveal="left" data-reveal-delay="60" class="lg:col-span-5 h-full bg-light-surface-container-low border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
                    <div class="h-72 lg:h-auto lg:flex-1 lg:min-h-72 lg:relative overflow-hidden border-b border-light-outline-variant">
                        <img src="{{ $direksi['image'] }}" alt="Direktur Utama Perumda Air Minum Tirta Kepri" class="w-full h-full lg:absolute lg:inset-0 object-cover object-top">
                    </div>
                    <div class="p-6 flex flex-col gap-4 shrink-0">
                        <div class="flex flex-col gap-1">
                            <span class="font-body text-label-sm text-light-primary">Direktur Utama</span>
                            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $direksi['nama'] }}</h3>
                            <span class="font-body text-body-md text-light-on-surface-variant">Perumda Air Minum Tirta Kepri</span>
                        </div>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            “{{ trim($direksi['kutipan'], '“”"') }}”
                        </p>
                    </div>
                </article>

                <!-- 6 Operational Bidang -->
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 auto-rows-fr items-stretch">
                    @foreach ($bidangCards as $card)
                        <div data-reveal="up" data-reveal-delay="{{ $loop->index * 70 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 flex flex-col gap-3">
                            <div class="w-10 h-10 rounded bg-light-surface-container-low {{ $card['color'] }} flex items-center justify-center">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $card['icon'] }}</span>
                            </div>
                            <h3 class="font-headline text-title-md text-light-on-surface">{{ $card['nama'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $card['deskripsi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: INFRASTRUKTUR & WILAYAH LAYANAN -->
    <section class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10" data-reveal="up">
                <div class="flex flex-col gap-2 max-w-xl">
                    <span class="font-body text-label-sm text-light-primary">Infrastruktur Utama</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Unit Produksi &amp; Wilayah Layanan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $infrastruktur['wilayah_layanan'] }}</p>
                </div>
                <a href="{{ route('kontak') }}" class="self-start md:self-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-body text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <span>Hubungi Kantor Layanan</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 auto-rows-fr items-stretch">
                @foreach ($infrastruktur['units'] as $unit)
                    @php
                        $unitColor = str_contains($unit['kategori'], 'Waduk') ? 'text-light-secondary' : 'text-light-primary';
                    @endphp
                    <div data-reveal="up" data-reveal-delay="{{ $loop->index * 80 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                        <span class="font-body text-label-sm {{ $unitColor }}">{{ $unit['kategori'] }}</span>
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $unit['nama'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $unit['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
