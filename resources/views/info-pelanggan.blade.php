@php
    $content = $content ?? \App\Models\LandingContent::publishedDataFor('info-pelanggan');
    $cekTagihan = $content['cek_tagihan'];
    $kanalPembayaran = $content['kanal_pembayaran'];
    $tarif = $content['tarif'];
    $jadwalPengaliran = $content['jadwal_pengaliran'];
    $pasangBaru = $content['pasang_baru'];
    $statusStyles = [
        'Pemeliharaan' => 'bg-light-tertiary-container text-light-on-tertiary-container',
        'Bergilir' => 'bg-light-primary-container text-light-on-primary-container',
        'Normal' => 'bg-light-secondary-container text-light-on-secondary-container',
    ];
@endphp

<x-layouts.public
    title="Info Pelanggan — Perusahaan Umum Daerah Air Minum Tirta Kepri"
    active-nav="info-pelanggan"
    lab-label="Info Waduk Tadah Hujan"
>

    <!-- Page Header Banner -->
    <section class="bg-light-inverse-surface text-light-inverse-on-surface py-14 md:py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-label-sm text-light-inverse-on-surface/80">
                <a href="{{ route('home') }}" class="hover:text-light-inverse-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-label-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-inverse-primary">Info Pelanggan</span>
            </nav>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
                Pusat Informasi &amp; Layanan Pelanggan
            </h1>

            <p class="font-body text-body-lg text-light-inverse-on-surface/90 max-w-prose text-pretty">
                Periksa tagihan rekening air bulanan, daftar tarif golongan pelanggan, jadwal distribusi air, serta panduan pasang sambungan baru.
            </p>
        </div>
    </section>

    <!-- SECTION 1: CEK TAGIHAN & KANAL PEMBAYARAN -->
    <section id="cek-tagihan" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Interactive Bill Checker -->
            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-6">
                <div class="flex items-center gap-3 border-b border-light-outline-variant pb-4">
                    <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
                    </div>
                    <div>
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Cek Tagihan Air</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Periode Tagihan {{ $cekTagihan['periode'] }}</p>
                    </div>
                </div>

                <form id="bill-check-form" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-4">
                    <label class="flex-1 flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nomor Sambungan / ID Pelanggan</span>
                        <input id="customer-id-input" type="text" value="{{ $cekTagihan['contoh_id'] }}" placeholder="Contoh: {{ $cekTagihan['contoh_id'] }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>Periksa Tagihan</span>
                    </button>
                </form>

                <!-- Bill Summary Result -->
                <div class="rounded bg-light-surface-container-low border border-light-outline-variant p-5 flex flex-col gap-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-body text-label-sm text-light-on-surface-variant">Nama Pelanggan</span>
                            <p class="font-headline text-title-md text-light-on-surface">Hendra Wijaya — Golongan R2 (Rumah Tangga)</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                            <span class="font-body text-label-sm">Siap Dibayar</span>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-light-outline-variant">
                        <div>
                            <span class="font-body text-label-sm text-light-on-surface-variant">ID Pelanggan</span>
                            <p id="bill-customer-id" class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $cekTagihan['contoh_id'] }}</p>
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

            <!-- Official Payment Channels -->
            <div class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-5">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Kanal Pembayaran Resmi</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Pembayaran rekening air dilayani {{ $cekTagihan['batas_bayar'] }} tanpa denda keterlambatan.
                </p>

                <div class="flex flex-col divide-y divide-light-outline-variant">
                    @foreach ($kanalPembayaran as $kanal)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center gap-3">
                            <span class="material-symbols-outlined text-title-md {{ $kanal['color'] }}" aria-hidden="true">{{ $kanal['icon'] }}</span>
                            <div>
                                <span class="font-body text-label-lg text-light-on-surface">{{ $kanal['title'] }}</span>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $kanal['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: DAFTAR TARIF GOLONGAN PELANGGAN -->
    <section class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-xl mb-8">
                <span class="font-body text-label-sm text-light-primary">Transparansi Tarif</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Tarif Air Minum per Golongan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Struktur tarif progresif berdasarkan pemakaian kubikasi air per bulan sesuai Peraturan Gubernur Kepulauan Riau.
                </p>
            </div>

            <div class="overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th class="px-5 py-3.5 font-body text-label-lg text-light-on-surface">Golongan</th>
                            <th class="px-5 py-3.5 font-body text-label-lg text-light-on-surface">Kategori Pelanggan</th>
                            <th class="px-5 py-3.5 font-body text-label-lg text-light-on-surface">0 – 10 m³</th>
                            <th class="px-5 py-3.5 font-body text-label-lg text-light-on-surface">11 – 20 m³</th>
                            <th class="px-5 py-3.5 font-body text-label-lg text-light-on-surface">&gt; 20 m³</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($tarif as $row)
                            <tr>
                                <td class="px-5 py-4 font-mono text-mono-md text-light-primary">{{ $row['kode'] }}</td>
                                <td class="px-5 py-4 font-body text-body-md text-light-on-surface">{{ $row['kategori'] }}</td>
                                <td class="px-5 py-4 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $row['tier_1'] }}</td>
                                <td class="px-5 py-4 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $row['tier_2'] }}</td>
                                <td class="px-5 py-4 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $row['tier_3'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- SECTION 3: INFO GANGGUAN & JADWAL GILIRAN AIR -->
    <section class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-xl mb-10">
                <span class="font-body text-label-sm text-light-primary">Status Distribusi</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Jadwal Pengaliran &amp; Pemeliharaan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($jadwalPengaliran as $item)
                    @php
                        $badgeClasses = $statusStyles[$item['status']] ?? 'bg-light-secondary-container text-light-on-secondary-container';
                    @endphp
                    <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-headline text-title-md text-light-on-surface">{{ $item['wilayah'] }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full {{ $badgeClasses }} font-body text-label-sm">{{ $item['status'] }}</span>
                            </div>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['keterangan'] }}</p>
                        </div>
                        <span class="font-body text-label-sm text-light-on-surface-variant">Diperbarui: {{ $item['diperbarui'] }}</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 4: PANDUAN PASANG BARU -->
    <section class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="flex flex-col gap-2 max-w-xl">
                    <span class="font-body text-label-sm text-light-secondary">Sambungan Baru</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Alur Pendaftaran Pasang Baru</h2>
                </div>
                <a href="{{ route('kontak') }}#formulir-kontak" class="self-start md:self-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                    <span>Ajukan Pasang Baru</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
                @foreach ($pasangBaru as $step)
                    <div class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                        <span class="font-body text-label-sm {{ $step['label_color'] }}">{{ $step['tahap'] }}</span>
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $step['judul'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $step['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
