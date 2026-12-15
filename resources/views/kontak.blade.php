@php
    $content = $content ?? \App\Models\LandingContent::publishedDataFor('kontak');
    $saluran = $content['saluran'];
    $kantorPusat = $content['kantor_pusat'];
    $formulir = $content['formulir'];
    $cabang = $content['cabang'];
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
                <span class="text-light-inverse-primary">Kontak</span>
            </nav>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
                Hubungi Perumda Air Minum Tirta Kepri
            </h1>

            <p class="font-body text-body-lg text-light-inverse-on-surface/90 max-w-prose text-pretty">
                Sampaikan pengaduan gangguan pipa, permohonan sambungan baru, atau pertanyaan seputar tagihan melalui kanal layanan resmi kami.
            </p>
        </div>
    </section>

    <!-- SECTION 1: 3-COLUMN QUICK CONTACT CHANNELS -->
    <section class="bg-light-surface-container-low py-12 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr items-stretch">
            <a href="tel:{{ $callCenterTel }}" data-reveal="up" data-reveal-delay="0" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-3 hover:border-light-primary transition-colors duration-state-change">
                <div class="w-12 h-12 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">support_agent</span>
                </div>
                <h2 class="font-headline text-title-md text-light-on-surface">Call Center 24 Jam</h2>
                <p class="font-mono text-mono-md text-light-primary tabular-nums">{{ $saluran['call_center']['value'] }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $saluran['call_center']['keterangan'] }}</p>
            </a>

            <a href="https://wa.me/{{ $waHref }}" target="_blank" rel="noopener noreferrer" data-reveal="up" data-reveal-delay="80" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-3 hover:border-light-primary transition-colors duration-state-change">
                <div class="w-12 h-12 rounded bg-light-surface-container-low text-light-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">chat</span>
                </div>
                <h2 class="font-headline text-title-md text-light-on-surface">WhatsApp Pengaduan</h2>
                <p class="font-mono text-mono-md text-light-secondary tabular-nums">{{ $saluran['whatsapp']['value'] }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $saluran['whatsapp']['keterangan'] }}</p>
            </a>

            <a href="mailto:{{ $saluran['email']['value'] }}" data-reveal="up" data-reveal-delay="160" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-3 hover:border-light-primary transition-colors duration-state-change">
                <div class="w-12 h-12 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">mail</span>
                </div>
                <h2 class="font-headline text-title-md text-light-on-surface">Email Resmi</h2>
                <p class="font-body text-body-lg text-light-primary">{{ $saluran['email']['value'] }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $saluran['email']['keterangan'] }}</p>
            </a>
        </div>
    </section>

    <!-- SECTION 2: FORMULIR PENGADUAN & KANTOR PUSAT -->
    <section id="formulir-kontak" class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            <!-- Contact Form -->
            <div data-reveal="left" class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 md:p-8 flex flex-col justify-between">
                <div class="flex flex-col gap-2 mb-6">
                    <span class="font-body text-label-sm text-light-primary">Formulir Daring</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">{{ $formulir['judul'] }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Isi data diri dan detail keperluan Anda. Tim pelayanan pelanggan akan menindaklanjuti pada jam kerja.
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
                                <a href="https://www.instagram.com/tirtakepri" target="_blank" rel="noopener noreferrer" class="hover:underline">Instagram</a>
                                <a href="https://www.facebook.com/pdamtirtakepri" target="_blank" rel="noopener noreferrer" class="hover:underline">Facebook</a>
                                <a href="https://twitter.com/tirtakepri" target="_blank" rel="noopener noreferrer" class="hover:underline">X</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: KANTOR CABANG & UNIT PELAYANAN -->
    <section class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-xl mb-10" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">Jaringan Kantor</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Kantor Cabang &amp; Loket Resmi</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr items-stretch">
                @foreach ($cabang as $branch)
                    <article data-reveal="up" data-reveal-delay="{{ $loop->index * 80 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                        <span class="font-body text-label-sm {{ $branch['color'] }}">{{ $branch['wilayah'] }}</span>
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $branch['nama'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $branch['alamat'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
