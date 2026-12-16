@php
    $banner = $content['banner'];
    $saluran = $content['saluran'];
    $kantorPusat = $content['kantor_pusat'];
    $formulir = $content['formulir'];
    $cabangSection = $content['cabang_section'];
    $cabang = $content['cabang'];
    $globalHeaderFooter = \App\Models\LandingContent::publishedDataFor('header-footer');
    $sosial = $globalHeaderFooter['sosial'];
    $callCenterTel = preg_replace('/[^0-9+]/', '', $saluran['call_center']['value']) ?: '077121574';
    $rawWaDigits = preg_replace('/[^0-9]/', '', $saluran['whatsapp']['value']) ?: '6281270182886';
    $waHref = str_starts_with($rawWaDigits, '0') ? '62'.substr($rawWaDigits, 1) : $rawWaDigits;
    $kategoriOptions = array_values(array_filter(array_map('trim', explode('|', $formulir['kategori']))));
@endphp

<x-layouts.public
    title="Kontak — Perusahaan Umum Daerah Air Minum Tirta Kepri"
    active-nav="kontak"
    lab-label="Info Waduk Tadah Hujan"
>

    <!-- Page Header Banner -->
    <section id="hubungi-kami" class="bg-light-inverse-surface text-light-inverse-on-surface py-14 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-4" data-reveal="up">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-label-sm text-light-inverse-on-surface/80">
                <a href="{{ route('home') }}" class="hover:text-light-inverse-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-label-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-inverse-primary">{{ $banner['breadcrumb'] }}</span>
            </nav>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
                {{ $banner['judul'] }}
            </h1>

            <p class="font-body text-body-lg text-light-inverse-on-surface/90 max-w-prose text-pretty">
                {{ $banner['deskripsi'] }}
            </p>
        </div>
    </section>

    <!-- SECTION 1: 6-CARD SERVICE CHANNELS & BRANCH LOCATIONS + SOCIAL STRIP -->
    <section class="bg-light-surface-container-low py-12 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            <div class="flex flex-col gap-2 max-w-2xl" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">{{ $cabangSection['badge'] }}</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">{{ $cabangSection['judul'] }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Pilih kantor layanan atau saluran bantuan resmi Perumda Air Minum Tirta Kepri yang Anda butuhkan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-fr items-stretch">
                @foreach ($cabang as $branch)
                    @php
                        $branchIcon = $loop->first ? 'apartment' : 'location_on';
                        $branchMapsUrl = $branch['maps_url'] ?? 'https://maps.google.com/?q='.urlencode((string) $branch['alamat']);
                    @endphp
                    <article data-reveal="up" data-reveal-delay="{{ $loop->index * 70 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col justify-between gap-5 hover:border-light-primary transition-colors duration-state-change">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-11 h-11 rounded bg-light-surface-container-low {{ $branch['color'] }} flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $branchIcon }}</span>
                                </div>
                                <span class="font-body text-label-sm {{ $branch['color'] }}">{{ $branch['wilayah'] }}</span>
                            </div>
                            <h3 class="font-headline text-title-md text-light-on-surface">{{ $branch['nama'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $branch['alamat'] }}</p>
                        </div>

                        <a
                            href="{{ $branchMapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="self-start inline-flex items-center gap-1.5 px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-body text-label-lg hover:border-light-primary hover:bg-light-surface-container transition-colors duration-state-change"
                        >
                            <span>Buka Maps</span>
                            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">open_in_new</span>
                        </a>
                    </article>
                @endforeach

                <!-- Call Center -->
                <article data-reveal="up" data-reveal-delay="210" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col justify-between gap-5 hover:border-light-primary transition-colors duration-state-change">
                    <div class="flex flex-col gap-3">
                        <div class="w-11 h-11 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">support_agent</span>
                        </div>
                        <h3 class="font-headline text-title-md text-light-on-surface">Call Center 24 Jam</h3>
                        <p class="font-mono text-mono-md text-light-primary tabular-nums">{{ $saluran['call_center']['value'] }}</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $saluran['call_center']['keterangan'] }}</p>
                    </div>

                    <a
                        href="tel:{{ $callCenterTel }}"
                        class="self-start inline-flex items-center gap-1.5 px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-body text-label-lg hover:border-light-primary hover:bg-light-surface-container transition-colors duration-state-change"
                    >
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">call</span>
                        <span>Panggil</span>
                    </a>
                </article>

                <!-- WhatsApp Pengaduan -->
                <article data-reveal="up" data-reveal-delay="280" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col justify-between gap-5 hover:border-light-primary transition-colors duration-state-change">
                    <div class="flex flex-col gap-3">
                        <div class="w-11 h-11 rounded bg-light-surface-container-low text-light-secondary flex items-center justify-center">
                            <i class="bi bi-whatsapp text-headline-sm" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-headline text-title-md text-light-on-surface">WhatsApp Pengaduan</h3>
                        <p class="font-mono text-mono-md text-light-secondary tabular-nums">{{ $saluran['whatsapp']['value'] }}</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $saluran['whatsapp']['keterangan'] }}</p>
                    </div>

                    <a
                        href="https://wa.me/{{ $waHref }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="self-start inline-flex items-center gap-1.5 px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-secondary font-body text-label-lg hover:border-light-secondary hover:bg-light-surface-container transition-colors duration-state-change"
                    >
                        <i class="bi bi-whatsapp text-body-lg" aria-hidden="true"></i>
                        <span>Chat WhatsApp</span>
                    </a>
                </article>

                <!-- Email Resmi -->
                <article data-reveal="up" data-reveal-delay="350" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col justify-between gap-5 hover:border-light-primary transition-colors duration-state-change">
                    <div class="flex flex-col gap-3">
                        <div class="w-11 h-11 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center">
                            <i class="bi bi-envelope-fill text-headline-sm" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-headline text-title-md text-light-on-surface">Email Resmi</h3>
                        <p class="font-body text-body-lg text-light-primary">{{ $saluran['email']['value'] }}</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $saluran['email']['keterangan'] }}</p>
                    </div>

                    <a
                        href="mailto:{{ $saluran['email']['value'] }}"
                        class="self-start inline-flex items-center gap-1.5 px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-body text-label-lg hover:border-light-primary hover:bg-light-surface-container transition-colors duration-state-change"
                    >
                        <i class="bi bi-send text-body-lg" aria-hidden="true"></i>
                        <span>Kirim Email</span>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 2: SOSIAL MEDIA KAMI (Instagram, Facebook, X) -->
    <section id="sosial-media" class="bg-light-surface-container-lowest py-14 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            <div class="flex flex-col gap-2 max-w-xl" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">Update &amp; Informasi Resmi</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Sosial Media Kami</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Ikuti kanal media sosial resmi Perumda Air Minum Tirta Kepri untuk pembaruan layanan dan pengumuman distribusi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr items-stretch">
                <a
                    href="{{ $sosial['instagram'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-reveal="up"
                    data-reveal-delay="0"
                    class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex items-center justify-between gap-4 hover:border-light-primary transition-colors duration-state-change"
                >
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-11 h-11 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-secondary flex items-center justify-center shrink-0">
                            <i class="bi bi-instagram text-headline-sm" aria-hidden="true"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <h3 class="font-headline text-title-md text-light-on-surface">Instagram</h3>
                            <span class="font-body text-body-md text-light-on-surface-variant truncate">@tirtakepri</span>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">open_in_new</span>
                </a>

                <a
                    href="{{ $sosial['facebook'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-reveal="up"
                    data-reveal-delay="80"
                    class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex items-center justify-between gap-4 hover:border-light-primary transition-colors duration-state-change"
                >
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-11 h-11 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary flex items-center justify-center shrink-0">
                            <i class="bi bi-facebook text-headline-sm" aria-hidden="true"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <h3 class="font-headline text-title-md text-light-on-surface">Facebook</h3>
                            <span class="font-body text-body-md text-light-on-surface-variant truncate">@pdamtirtakepri</span>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">open_in_new</span>
                </a>

                <a
                    href="{{ $sosial['twitter'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-reveal="up"
                    data-reveal-delay="160"
                    class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex items-center justify-between gap-4 hover:border-light-primary transition-colors duration-state-change"
                >
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-11 h-11 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface flex items-center justify-center shrink-0">
                            <i class="bi bi-twitter-x text-headline-sm" aria-hidden="true"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <h3 class="font-headline text-title-md text-light-on-surface">X</h3>
                            <span class="font-body text-body-md text-light-on-surface-variant truncate">@PDAMTirtaKepri</span>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">open_in_new</span>
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION 3: FORMULIR PENGADUAN & KANTOR PUSAT -->
    <section id="formulir-kontak" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            <!-- Contact Form -->
            <div data-reveal="left" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 md:p-8 flex flex-col justify-between">
                <div class="flex flex-col gap-2 mb-6">
                    <span class="font-body text-label-sm text-light-primary">Formulir Daring</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">{{ $formulir['judul'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $formulir['deskripsi'] }}
                    </p>
                </div>

                <form id="contact-page-form" method="POST" action="{{ route('contact-messages.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <input type="hidden" name="source" value="kontak">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nama Lengkap</span>
                        <input name="sender_name" type="text" required placeholder="Masukkan nama Anda" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nomor Pelanggan (Opsional)</span>
                        <input name="customer_number" type="text" placeholder="Contoh: 0104-002891" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nomor Telepon / WhatsApp</span>
                        <input name="phone" type="tel" required placeholder="0812-xxxx-xxxx" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Kategori Keperluan</span>
                        <select name="category" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            @foreach ($kategoriOptions as $option)
                                <option>{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Alamat Lengkap &amp; Detail Pesan</span>
                        <textarea name="message" rows="4" required placeholder="Tuliskan nama jalan, kecamatan, dan rincian kendala atau pertanyaan Anda..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"></textarea>
                    </label>

                    <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-4 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                            <span>Kirim Pesan</span>
                        </button>
                        <span id="contact-page-feedback" @if (! session('contact_status')) hidden @endif class="font-body text-label-sm text-light-secondary">
                            {{ session('contact_status', $formulir['pesan_konfirmasi']) }}
                        </span>
                    </div>
                </form>
            </div>

            <!-- Kantor Pusat & Operational Hours -->
            <div data-reveal="right" data-reveal-delay="100" class="h-full flex flex-col gap-6">
                <div class="rounded-md overflow-hidden border border-light-outline-variant shadow-sm shrink-0">
                    <img src="{{ $kantorPusat['image'] }}" alt="Kantor Pusat Perumda Air Minum Tirta Kepri" class="w-full h-56 object-cover">
                </div>

                <div class="flex-1 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Kantor Pusat &amp; Jam Layanan</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $kantorPusat['alamat'] }}
                    </p>

                    <div class="flex flex-col divide-y divide-light-outline-variant pt-2">
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <span class="font-body text-body-md text-light-on-surface">Senin – Kamis</span>
                            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $kantorPusat['senin_kamis'] }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <span class="font-body text-body-md text-light-on-surface">Jumat</span>
                            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $kantorPusat['jumat'] }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <span class="font-body text-body-md text-light-on-surface">Unit Reaksi Cepat</span>
                            <span class="font-body text-label-sm text-light-secondary">{{ $kantorPusat['urc'] }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between gap-2 flex-wrap">
                            <span class="font-body text-body-md text-light-on-surface">Media Sosial Resmi</span>
                            <div class="flex items-center gap-3 font-body text-label-sm text-light-primary">
                                <a href="{{ $sosial['instagram'] }}" target="_blank" rel="noopener noreferrer" class="hover:underline">Instagram</a>
                                <a href="{{ $sosial['facebook'] }}" target="_blank" rel="noopener noreferrer" class="hover:underline">Facebook</a>
                                <a href="{{ $sosial['twitter'] }}" target="_blank" rel="noopener noreferrer" class="hover:underline">X</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.public>
