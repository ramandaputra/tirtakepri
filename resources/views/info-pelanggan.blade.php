@php
    $content = $content ?? \App\Models\LandingContent::publishedDataFor('info-pelanggan');
    $banner = $content['banner'];
    $cekTagihan = $content['cek_tagihan'];
    $tarifSection = $content['tarif_section'];
    $jadwalSection = $content['jadwal_section'];
    $pasangBaruSection = $content['pasang_baru_section'];
    $kanalPembayaran = $content['kanal_pembayaran'];
    $pembayaranOnline = $content['pembayaran_online'];
    $tarif = $content['tarif'];
    $bebanTetap = $content['beban_tetap'];
    $biayaAdministrasi = $content['biaya_administrasi'];
    $dendaKeterlambatan = $content['denda_keterlambatan'];
    $bebanByKey = collect($bebanTetap)->pluck('biaya', 'kelompok_key')->all();
    $tarifGroups = collect($tarif)->groupBy('kelompok');
    $dendaGroups = collect($dendaKeterlambatan)->groupBy('kelompok');
    $parseRupiah = static fn (string $value): int => (int) preg_replace('/\D/', '', $value);
    $simulatorTarifs = collect($tarif)->map(function (array $row) use ($bebanByKey, $parseRupiah): array {
        return [
            'kode' => $row['kode'],
            'kelompok' => $row['kelompok'],
            'label' => $row['kelompok'].' — '.$row['kategori'],
            'tarif' => [
                $parseRupiah($row['tier_1']),
                $parseRupiah($row['tier_2']),
                $parseRupiah($row['tier_3']),
                $parseRupiah($row['tier_4']),
            ],
            'beban' => $parseRupiah($bebanByKey[$row['kelompok_key']] ?? '0'),
        ];
    })->values()->all();
    $defaultSimTarif = collect($simulatorTarifs)->firstWhere('kode', '2.B') ?? $simulatorTarifs[0];
    $jadwalPengaliran = $content['jadwal_pengaliran'];
    $pasangBaru = $content['pasang_baru'];
    $statusStyles = [
        'Pemeliharaan' => 'bg-light-tertiary-container text-light-on-tertiary-container',
        'Gangguan' => 'bg-light-error-container text-light-on-error-container',
        'Bergilir' => 'bg-light-primary-container text-light-on-primary-container',
        'Normal' => 'bg-light-secondary-container text-light-on-secondary-container',
    ];
    $onlineIcons = [
        'shopping_bag',
        'shopping_cart',
        'storefront',
        'local_shipping',
        'credit_card',
        'account_balance_wallet',
        'two_wheeler',
        'link',
        'payments',
        'smartphone',
        'bolt',
    ];
@endphp

<x-layouts.public
    title="Info Pelanggan — Perusahaan Umum Daerah Air Minum Tirta Kepri"
    active-nav="info-pelanggan"
    lab-label="Info Waduk Tadah Hujan"
>

    <!-- Page Header Banner -->
    <section class="bg-light-inverse-surface text-light-inverse-on-surface py-14 md:py-16">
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

    <!-- SECTION 1: CEK TAGIHAN & KANAL PEMBAYARAN -->
    <section id="cek-tagihan" class="bg-light-surface-container-low py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            <!-- Landscape Interactive Bill Checker -->
            <div data-reveal="up">
                <x-bill-checker
                    :periode="$cekTagihan['periode']"
                    :contoh-id="$cekTagihan['contoh_id']"
                    heading-tag="h2"
                    icon="receipt_long"
                    :landscape="true"
                />
            </div>

            <!-- Official Payment Counters & Online Channels -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Loket-Loket Pembayaran -->
                <div data-reveal="left" data-reveal-delay="60" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-4">
                    <div class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Loket-Loket Pembayaran</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Dilayani {{ $cekTagihan['batas_bayar'] }} tanpa denda keterlambatan.
                        </p>
                    </div>

                    <ul class="flex flex-col gap-3">
                        @foreach ($kanalPembayaran as $kanal)
                            <li class="flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-body-lg {{ $kanal['color'] }} shrink-0 mt-0.5" aria-hidden="true">{{ $kanal['icon'] }}</span>
                                <span class="font-body text-body-md text-light-on-surface leading-snug">{{ $kanal['detail'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Pembayaran Online -->
                <div data-reveal="right" data-reveal-delay="120" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-4">
                    <div class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Pembayaran Online</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Tersedia melalui aplikasi belanja dan dompet digital resmi mitra Tirta Kepri.
                        </p>
                    </div>

                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
                        @foreach ($pembayaranOnline as $index => $platform)
                            @php
                                $onlineIcon = $onlineIcons[$index] ?? 'payments';
                                $onlineColor = $index % 2 === 0 ? 'text-light-primary' : 'text-light-secondary';
                            @endphp
                            <li class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-body-lg {{ $onlineColor }} shrink-0" aria-hidden="true">{{ $onlineIcon }}</span>
                                <span class="font-body text-body-md text-light-on-surface leading-snug">{{ $platform }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: DAFTAR TARIF GOLONGAN PELANGGAN -->
    <section class="bg-light-surface-container-lowest py-16">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-2xl mb-8" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">{{ $tarifSection['badge'] }}</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">{{ $tarifSection['judul'] }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    {{ $tarifSection['deskripsi'] }}
                </p>
            </div>

            <!-- Tabel Utama: Tarif Air Minum per Kelompok & Blok Pemakaian -->
            <div data-reveal="up" data-reveal-delay="60" class="overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th rowspan="2" class="px-4 py-3 font-body text-label-lg text-light-on-surface w-14">No</th>
                            <th rowspan="2" class="px-4 py-3 font-body text-label-lg text-light-on-surface min-w-[260px]">Kelompok Pelanggan</th>
                            <th colspan="4" class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-center border-b border-light-outline-variant/70">Blok Pemakaian (m³) / Tarif</th>
                            <th rowspan="2" class="px-4 py-3 font-body text-label-lg text-light-on-surface text-right whitespace-nowrap">Beban Tetap</th>
                        </tr>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-right whitespace-nowrap">0–10 m³</th>
                            <th class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-right whitespace-nowrap">11–20 m³</th>
                            <th class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-right whitespace-nowrap">21–30 m³</th>
                            <th class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-right whitespace-nowrap">&gt; 30 m³</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($tarifGroups as $kelompok => $rows)
                            @php
                                $firstRow = $rows->first();
                                $bebanValue = $bebanByKey[$firstRow['kelompok_key']] ?? '-';
                                $prevSubkelompok = null;
                            @endphp
                            <tr class="bg-light-surface-container-low/70">
                                <td class="px-4 py-3 font-mono text-mono-md text-light-primary font-semibold">{{ $firstRow['no'] }}</td>
                                <td colspan="5" class="px-4 py-3 font-headline text-label-lg text-light-on-surface">{{ $kelompok }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md text-light-primary text-right tabular-nums whitespace-nowrap">{{ $bebanValue }}</td>
                            </tr>
                            @foreach ($rows as $row)
                                @if ($row['subkelompok'] !== null && $row['subkelompok'] !== $prevSubkelompok)
                                    @php
                                        $prevSubkelompok = $row['subkelompok'];
                                    @endphp
                                    <tr class="bg-light-surface-container-lowest">
                                        <td class="px-4 py-2"></td>
                                        <td colspan="6" class="px-4 py-2 pl-7 font-headline text-label-sm text-light-on-surface-variant">{{ $row['subkelompok'] }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td class="px-4 py-3 font-mono text-label-sm text-light-on-surface-variant"></td>
                                    <td class="px-4 py-3 {{ $row['subkelompok'] !== null ? 'pl-10' : 'pl-7' }} font-body text-body-md text-light-on-surface">{{ $row['kategori'] }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $row['tier_1'] }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $row['tier_2'] }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $row['tier_3'] }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $row['tier_4'] }}</td>
                                    <td class="px-4 py-3"></td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Biaya Administrasi, Beban Tetap & Denda Keterlambatan -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8 items-stretch">
                <!-- Left Stack: Biaya Administrasi & Beban Tetap -->
                <div class="h-full flex flex-col gap-6" data-reveal="left" data-reveal-delay="60">
                    <!-- Biaya Administrasi -->
                    <div class="flex-1 flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-light-outline-variant bg-light-surface-container-low">
                            <h3 class="font-headline text-headline-sm text-light-on-surface">Biaya Administrasi</h3>
                        </div>
                        <div class="overflow-x-auto flex-1">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low/50">
                                        <th class="px-4 py-3 font-body text-label-sm text-light-on-surface w-12">No</th>
                                        <th class="px-4 py-3 font-body text-label-sm text-light-on-surface">Uraian</th>
                                        <th class="px-4 py-3 font-body text-label-sm text-light-on-surface text-right whitespace-nowrap">Biaya (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-light-outline-variant">
                                    @php
                                        $renderedAdminGroups = [];
                                    @endphp
                                    @foreach ($biayaAdministrasi as $item)
                                        @if ($item['grup'] !== null && ! in_array($item['grup'], $renderedAdminGroups, true))
                                            @php
                                                $renderedAdminGroups[] = $item['grup'];
                                            @endphp
                                            <tr class="bg-light-surface-container-low/70">
                                                <td class="px-4 py-2.5 font-mono text-mono-md text-light-primary">{{ $item['no'] }}</td>
                                                <td colspan="2" class="px-4 py-2.5 font-headline text-label-lg text-light-on-surface">{{ $item['grup'] }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface-variant">{{ $item['grup'] === null ? $item['no'] : '' }}</td>
                                            <td class="px-4 py-3 {{ $item['grup'] !== null ? 'pl-8' : '' }} font-body text-body-md text-light-on-surface">{{ $item['uraian'] }}</td>
                                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $item['biaya'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Beban Tetap -->
                    <div class="shrink-0 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-light-outline-variant bg-light-surface-container-low">
                            <h3 class="font-headline text-headline-sm text-light-on-surface">Beban Tetap</h3>
                            <p class="font-body text-label-sm text-light-on-surface-variant mt-1">
                                Pengganti Biaya Pemeliharaan Meter dan Biaya Rekening Biasa per Bulan / Faktur
                            </p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low/50">
                                        <th class="px-4 py-3 font-body text-label-sm text-light-on-surface w-12">No</th>
                                        <th class="px-4 py-3 font-body text-label-sm text-light-on-surface">Kelompok Pelanggan</th>
                                        <th class="px-4 py-3 font-body text-label-sm text-light-on-surface text-right whitespace-nowrap">Beban Tetap (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-light-outline-variant">
                                    @foreach ($bebanTetap as $item)
                                        <tr>
                                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface-variant">{{ $item['no'] }}</td>
                                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $item['kelompok'] }}</td>
                                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $item['biaya'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Denda Keterlambatan -->
                <div data-reveal="right" data-reveal-delay="120" class="h-full flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-light-outline-variant bg-light-surface-container-low">
                        <h3 class="font-headline text-headline-sm text-light-on-surface">Denda Keterlambatan Pembayaran Tagihan Air</h3>
                    </div>
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-light-outline-variant bg-light-surface-container-low/50">
                                    <th rowspan="2" class="px-4 py-3 font-body text-label-sm text-light-on-surface w-12">No</th>
                                    <th rowspan="2" class="px-4 py-3 font-body text-label-sm text-light-on-surface">Kelompok Pelanggan</th>
                                    <th colspan="2" class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-center border-b border-light-outline-variant/70">Lama Keterlambatan</th>
                                </tr>
                                <tr class="border-b border-light-outline-variant bg-light-surface-container-low/50">
                                    <th class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-right whitespace-nowrap">1 Bulan (Rp)</th>
                                    <th class="px-4 py-2 font-body text-label-sm text-light-on-surface-variant text-right whitespace-nowrap">2 Bulan (Rp)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-light-outline-variant">
                                @foreach ($dendaGroups as $kelompok => $rows)
                                    @php
                                        $firstDenda = $rows->first();
                                    @endphp
                                    <tr class="bg-light-surface-container-low/70">
                                        <td class="px-4 py-2.5 font-mono text-mono-md text-light-primary font-semibold">{{ $firstDenda['no'] }}</td>
                                        <td colspan="3" class="px-4 py-2.5 font-headline text-label-lg text-light-on-surface">{{ $kelompok }}</td>
                                    </tr>
                                    @foreach ($rows as $row)
                                        <tr>
                                            <td class="px-4 py-3"></td>
                                            <td class="px-4 py-3 pl-7 font-body text-body-md text-light-on-surface">{{ $row['kategori'] }}</td>
                                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $row['denda_1_bulan'] }}</td>
                                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface text-right tabular-nums whitespace-nowrap">{{ $row['denda_2_bulan'] }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Simulasi Tarif Air 2025 -->
            <div id="simulasi-tarif" data-reveal="up" data-reveal-delay="80" class="mt-8 bg-light-surface-container-low border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-6">
                <div class="flex items-center gap-3 border-b border-light-outline-variant pb-4">
                    <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">calculate</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Simulasi Tarif Air 2025</h3>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                    <!-- Input & Total Summary -->
                    <div class="flex flex-col justify-between gap-4">
                        <form id="tariff-simulator-form" data-sim-tarifs='@json($simulatorTarifs)' class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                            <label class="sm:col-span-8 flex flex-col gap-1.5">
                                <span class="font-body text-label-lg text-light-on-surface">Golongan Pelanggan</span>
                                <select id="sim-golongan" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    @foreach ($tarifGroups as $kelompok => $rows)
                                        <optgroup label="{{ $kelompok }}">
                                            @foreach ($rows as $row)
                                                <option value="{{ $row['kode'] }}" @selected($row['kode'] === $defaultSimTarif['kode'])>
                                                    {{ $row['kategori'] }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </label>

                            <label class="sm:col-span-4 flex flex-col gap-1.5">
                                <span class="font-body text-label-lg text-light-on-surface">Pemakaian (m³)</span>
                                <input id="sim-pemakaian" type="number" min="0" step="1" value="22" placeholder="0" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </label>
                        </form>

                        <div class="flex-1 rounded bg-light-surface-container-lowest border border-light-outline-variant p-5 flex flex-col justify-center gap-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-body text-label-sm text-light-on-surface-variant">Estimasi Total Tagihan</span>
                                <span id="sim-out-golongan" class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary font-body text-label-sm">{{ $defaultSimTarif['label'] }}</span>
                            </div>
                            <p id="sim-out-total" class="font-mono text-headline-lg-mobile md:text-headline-lg text-light-primary tabular-nums">Rp 111.400</p>
                            <p id="sim-out-terbilang" class="font-body text-body-md text-light-on-surface-variant">Seratus sebelas ribu empat ratus rupiah</p>
                        </div>
                    </div>

                    <!-- Rincian Perhitungan -->
                    <div class="h-full rounded bg-light-surface-container-lowest border border-light-outline-variant p-5 flex flex-col justify-center divide-y divide-light-outline-variant">
                        <div class="py-2.5 first:pt-0 flex items-center justify-between gap-3">
                            <span class="font-body text-body-md text-light-on-surface-variant">Blok I (0–10 m³) &middot; <span id="sim-out-b1-detail" class="font-mono text-label-sm text-light-on-surface">10 m³ &times; Rp 3.600</span></span>
                            <span id="sim-out-b1-total" class="font-mono text-mono-md text-light-on-surface tabular-nums">Rp 36.000</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <span class="font-body text-body-md text-light-on-surface-variant">Blok II (11–20 m³) &middot; <span id="sim-out-b2-detail" class="font-mono text-label-sm text-light-on-surface">10 m³ &times; Rp 4.300</span></span>
                            <span id="sim-out-b2-total" class="font-mono text-mono-md text-light-on-surface tabular-nums">Rp 43.000</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <span class="font-body text-body-md text-light-on-surface-variant">Blok III (21–30 m³) &middot; <span id="sim-out-b3-detail" class="font-mono text-label-sm text-light-on-surface">2 m³ &times; Rp 6.200</span></span>
                            <span id="sim-out-b3-total" class="font-mono text-mono-md text-light-on-surface tabular-nums">Rp 12.400</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <span class="font-body text-body-md text-light-on-surface-variant">Blok IV (&gt; 30 m³) &middot; <span id="sim-out-b4-detail" class="font-mono text-label-sm text-light-on-surface">0 m³ &times; Rp 8.600</span></span>
                            <span id="sim-out-b4-total" class="font-mono text-mono-md text-light-on-surface tabular-nums">Rp 0</span>
                        </div>
                        <div class="py-2.5 last:pb-0 flex items-center justify-between gap-3">
                            <span class="font-body text-label-lg text-light-on-surface">Beban Tetap Bulanan</span>
                            <span id="sim-out-beban" class="font-mono text-mono-md text-light-primary tabular-nums">Rp 20.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: INFO GANGGUAN & JADWAL GILIRAN AIR -->
    <section class="bg-light-surface-container-low py-16">
        @php
            $hasDisruptionOrRationing = collect($jadwalPengaliran)->contains(
                fn (array $item): bool => in_array($item['status'] ?? '', ['Pemeliharaan', 'Gangguan', 'Bergilir'], true)
            );
        @endphp
        <div class="max-w-[1200px] mx-auto px-4 md:px-6">
            <div class="flex flex-col gap-2 max-w-xl mb-8" data-reveal="up">
                <span class="font-body text-label-sm text-light-primary">{{ $jadwalSection['badge'] }}</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">{{ $jadwalSection['judul'] }}</h2>
            </div>

            @if (! $hasDisruptionOrRationing)
                <div data-reveal="up" data-reveal-delay="40" class="mb-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant px-5 py-4 flex items-center gap-3">
                    <span class="material-symbols-outlined text-headline-sm text-light-secondary shrink-0" aria-hidden="true">check_circle</span>
                    <p class="font-body text-body-md text-light-on-surface">
                        Saat ini belum ada gangguan maupun jadwal giliran air. Seluruh wilayah layanan mengalir normal.
                    </p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr items-stretch">
                @foreach ($jadwalPengaliran as $item)
                    @php
                        $badgeClasses = $statusStyles[$item['status']] ?? 'bg-light-secondary-container text-light-on-secondary-container';
                    @endphp
                    <article data-reveal="up" data-reveal-delay="{{ $loop->index * 80 }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-headline text-title-md text-light-on-surface">{{ $item['wilayah'] }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full {{ $badgeClasses }} font-body text-label-sm">{{ $item['status'] }}</span>
                            </div>
                            <x-advisory-details :text="$item['keterangan']" :title="$item['wilayah']" :columns="2" />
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
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10" data-reveal="up">
                <div class="flex flex-col gap-2 max-w-xl">
                    <span class="font-body text-label-sm text-light-secondary">{{ $pasangBaruSection['badge'] }}</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">{{ $pasangBaruSection['judul'] }}</h2>
                </div>
                <button
                    type="button"
                    data-pasang-baru-trigger
                    aria-haspopup="dialog"
                    aria-controls="pasang-baru-modal"
                    class="self-start md:self-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                    <span>{{ $pasangBaruSection['cta_label'] }}</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 auto-rows-fr items-stretch">
                @foreach ($pasangBaru as $step)
                    <div data-reveal="up" data-reveal-delay="{{ $loop->index * 80 }}" class="h-full bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                        <span class="font-body text-label-sm {{ $step['label_color'] }}">{{ $step['tahap'] }}</span>
                        <h3 class="font-headline text-title-md text-light-on-surface">{{ $step['judul'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $step['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
