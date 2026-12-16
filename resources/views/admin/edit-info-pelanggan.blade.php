@php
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
    $jadwalPengaliran = $content['jadwal_pengaliran'];
    $pasangBaru = $content['pasang_baru'];
@endphp

<x-layouts.admin
    title="Edit Info Pelanggan — Control Panel CMS Tirta Kepri"
    active-nav="info-pelanggan"
    :record-status="$recordStatus"
    search-placeholder="Cari bagian tarif, biaya admin, denda, atau jadwal..."
    search-aria-label="Cari bagian editor info pelanggan"
    page-title="Edit Halaman Info Pelanggan"
    page-description="Kelola pengaturan cek tagihan, loket-loket pembayaran, tarif progresif Kelompok I–Khusus, beban tetap, biaya administrasi, denda keterlambatan, jadwal pengaliran, dan alur pasang baru."
    :preview-url="route('info-pelanggan')"
    preview-label="Pratinjau Info Pelanggan"
>
    <form id="edit-info-pelanggan-form" method="POST" action="{{ route('admin.info-pelanggan.update') }}" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <!-- Banner Halaman Info Pelanggan -->
        <section data-editor-section="banner header info pelanggan breadcrumb deskripsi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Banner Halaman Info Pelanggan</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="info-banner-breadcrumb" class="font-body text-label-sm text-light-on-surface-variant">Teks Breadcrumb</label>
                    <input id="info-banner-breadcrumb" name="banner[breadcrumb]" type="text" required value="{{ old('banner.breadcrumb', $banner['breadcrumb']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="info-banner-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Utama Banner</label>
                    <input id="info-banner-judul" name="banner[judul]" type="text" required value="{{ old('banner.judul', $banner['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-3 flex flex-col gap-1.5">
                    <label for="info-banner-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Singkat Banner</label>
                    <textarea id="info-banner-deskripsi" name="banner[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('banner.deskripsi', $banner['deskripsi']) }}</textarea>
                </div>
            </div>
        </section>

        <!-- Row 1: Pengaturan Cek Tagihan Air -->
        <section data-editor-section="cek tagihan periode batas bayar denda nomor sambungan" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">1. Pengaturan Cek Tagihan Air</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="cek-periode" class="font-body text-label-sm text-light-on-surface-variant">Periode Tagihan Aktif</label>
                    <input id="cek-periode" name="cek_tagihan[periode]" type="text" required value="{{ old('cek_tagihan.periode', $cekTagihan['periode']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="cek-batas-bayar" class="font-body text-label-sm text-light-on-surface-variant">Batas Bayar Bebas Denda</label>
                    <input id="cek-batas-bayar" name="cek_tagihan[batas_bayar]" type="text" required value="{{ old('cek_tagihan.batas_bayar', $cekTagihan['batas_bayar']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="cek-contoh-id" class="font-body text-label-sm text-light-on-surface-variant">Contoh Format Nomor Sambungan</label>
                    <input id="cek-contoh-id" name="cek_tagihan[contoh_id]" type="text" required value="{{ old('cek_tagihan.contoh_id', $cekTagihan['contoh_id']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>
        </section>

        <!-- Row 2: Loket & Pembayaran Online -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            <!-- 2. Loket-Loket Pembayaran -->
            <section data-editor-section="loket pembayaran kantor pusat cabang pospay griya bayar bank riau kepri indomaret" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-3">
                <h2 class="font-headline text-headline-sm text-light-on-surface">2. Loket-Loket Pembayaran</h2>

                @foreach ($kanalPembayaran as $index => $kanal)
                    <div class="flex flex-col gap-1">
                        <label for="kanal-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Loket {{ $index + 1 }} — {{ $kanal['title'] }}</label>
                        <input id="kanal-{{ $index + 1 }}" name="kanal_pembayaran[{{ $index }}]" type="text" required value="{{ old("kanal_pembayaran.{$index}", $kanal['detail']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                @endforeach
            </section>

            <!-- 3. Pembayaran Online -->
            <section data-editor-section="pembayaran online shopee tokopedia bukalapak lazada blibli dana gojek linkaja kredivo sepulsa fastpay" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-3">
                <h2 class="font-headline text-headline-sm text-light-on-surface">3. Pembayaran Online</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($pembayaranOnline as $index => $platform)
                        <div class="flex flex-col gap-1">
                            <label for="online-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Kanal Online {{ $index + 1 }}</label>
                            <input id="online-{{ $index + 1 }}" name="pembayaran_online[{{ $index }}]" type="text" required value="{{ old("pembayaran_online.{$index}", $platform) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Row 2: Tabel Tarif Progresif per Golongan -->
        <section data-editor-section="tarif air minum kelompok golongan progresif kubikasi beban tetap" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">4. Tarif Air Minum per Golongan (Rp / m³)</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tarif blok pemakaian 0–10 m³, 11–20 m³, 21–30 m³, dan &gt; 30 m³ untuk Kelompok I sampai Kelompok Khusus.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="tarif-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                    <input id="tarif-section-badge" name="tarif_section[badge]" type="text" required value="{{ old('tarif_section.badge', $tarifSection['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="tarif-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Tarif</label>
                    <input id="tarif-section-judul" name="tarif_section[judul]" type="text" required value="{{ old('tarif_section.judul', $tarifSection['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-2 flex flex-col gap-1">
                    <label for="tarif-section-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Pengantar Tarif</label>
                    <textarea id="tarif-section-deskripsi" name="tarif_section[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('tarif_section.deskripsi', $tarifSection['deskripsi']) }}</textarea>
                </div>
            </div>

            <div class="overflow-x-auto border border-light-outline-variant rounded">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface min-w-[240px]">Kelompok &amp; Golongan</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">0–10 m³</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">11–20 m³</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">21–30 m³</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">&gt; 30 m³</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @php
                            $prevKelompok = null;
                            $prevSub = null;
                        @endphp
                        @foreach ($tarif as $index => $row)
                            @if ($row['kelompok'] !== $prevKelompok)
                                @php
                                    $prevKelompok = $row['kelompok'];
                                    $prevSub = null;
                                @endphp
                                <tr class="bg-light-surface-container-low/80">
                                    <td colspan="5" class="px-4 py-2.5 font-headline text-label-lg text-light-primary">
                                        {{ $row['no'] }}. {{ $row['kelompok'] }} (Beban Tetap: {{ $bebanByKey[$row['kelompok_key']] ?? '-' }})
                                    </td>
                                </tr>
                            @endif
                            @if ($row['subkelompok'] !== null && $row['subkelompok'] !== $prevSub)
                                @php
                                    $prevSub = $row['subkelompok'];
                                @endphp
                                <tr class="bg-light-surface-container-lowest">
                                    <td colspan="5" class="px-4 py-2 pl-6 font-headline text-label-sm text-light-on-surface-variant">{{ $row['subkelompok'] }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="px-4 py-2.5 {{ $row['subkelompok'] !== null ? 'pl-8' : 'pl-6' }} font-body text-body-md text-light-on-surface">{{ $row['kategori'] }}</td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="tarif[{{ $index }}][tier_1]" aria-label="Tarif {{ $row['kategori'] }} 0-10 m3" required value="{{ old("tarif.{$index}.tier_1", $row['tier_1']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="tarif[{{ $index }}][tier_2]" aria-label="Tarif {{ $row['kategori'] }} 11-20 m3" required value="{{ old("tarif.{$index}.tier_2", $row['tier_2']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="tarif[{{ $index }}][tier_3]" aria-label="Tarif {{ $row['kategori'] }} 21-30 m3" required value="{{ old("tarif.{$index}.tier_3", $row['tier_3']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="tarif[{{ $index }}][tier_4]" aria-label="Tarif {{ $row['kategori'] }} &gt;30 m3" required value="{{ old("tarif.{$index}.tier_4", $row['tier_4']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Row 3: Beban Tetap & Biaya Administrasi -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            <!-- 4. Beban Tetap -->
            <section data-editor-section="beban tetap pemeliharaan meter rekening bulanan" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">5. Beban Tetap per Kelompok</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Pengganti biaya pemeliharaan meter dan rekening per bulan/faktur (otomatis tersinkron ke tabel tarif).</p>
                </div>

                <div class="flex flex-col gap-3">
                    @foreach ($bebanTetap as $index => $item)
                        <div class="flex items-center justify-between gap-4">
                            <label for="beban-tetap-{{ $index + 1 }}" class="font-body text-body-md text-light-on-surface">{{ $item['no'] }}. {{ $item['kelompok'] }}</label>
                            <input id="beban-tetap-{{ $index + 1 }}" name="beban_tetap[{{ $index }}][biaya]" type="text" required value="{{ old("beban_tetap.{$index}.biaya", $item['biaya']) }}" class="w-36 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 5. Biaya Administrasi -->
            <section data-editor-section="biaya administrasi sticker barcode plat balik nama pendaftaran" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">6. Biaya Administrasi</h2>

                <div class="flex flex-col gap-2.5">
                    @foreach ($biayaAdministrasi as $index => $item)
                        <div class="flex items-center justify-between gap-4">
                            <label for="biaya-admin-{{ $index + 1 }}" class="font-body text-body-md text-light-on-surface">
                                @if ($item['grup'])
                                    Biaya Pendaftaran — {{ $item['uraian'] }}
                                @else
                                    {{ $item['no'] }}. {{ $item['uraian'] }}
                                @endif
                            </label>
                            <input id="biaya-admin-{{ $index + 1 }}" name="biaya_administrasi[{{ $index }}][biaya]" type="text" required value="{{ old("biaya_administrasi.{$index}.biaya", $item['biaya']) }}" class="w-36 shrink-0 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Row 4: Denda Keterlambatan -->
        <section data-editor-section="denda keterlambatan pembayaran tagihan air 1 bulan 2 bulan" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">7. Denda Keterlambatan Pembayaran Tagihan Air</h2>

            <div class="overflow-x-auto border border-light-outline-variant rounded">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface">Kelompok &amp; Golongan</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">1 Bulan (Rp)</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface whitespace-nowrap">2 Bulan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @php
                            $prevDendaKelompok = null;
                        @endphp
                        @foreach ($dendaKeterlambatan as $index => $row)
                            @if ($row['kelompok'] !== $prevDendaKelompok)
                                @php
                                    $prevDendaKelompok = $row['kelompok'];
                                @endphp
                                <tr class="bg-light-surface-container-low/80">
                                    <td colspan="3" class="px-4 py-2 font-headline text-label-lg text-light-primary">{{ $row['no'] }}. {{ $row['kelompok'] }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="px-4 py-2.5 pl-6 font-body text-body-md text-light-on-surface">{{ $row['kategori'] }}</td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="denda_keterlambatan[{{ $index }}][denda_1_bulan]" aria-label="Denda 1 bulan {{ $row['kategori'] }}" required value="{{ old("denda_keterlambatan.{$index}.denda_1_bulan", $row['denda_1_bulan']) }}" class="w-32 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="denda_keterlambatan[{{ $index }}][denda_2_bulan]" aria-label="Denda 2 bulan {{ $row['kategori'] }}" required value="{{ old("denda_keterlambatan.{$index}.denda_2_bulan", $row['denda_2_bulan']) }}" class="w-32 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Row 5: Jadwal Pengaliran & Alur Pasang Baru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 7. Jadwal Pengaliran & Pemeliharaan -->
            <section data-editor-section="jadwal pengaliran pemeliharaan tanjungpinang tanjung uban kijang" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">8. Jadwal Pengaliran &amp; Pemeliharaan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="jadwal-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                        <input id="jadwal-section-badge" name="jadwal_section[badge]" type="text" required value="{{ old('jadwal_section.badge', $jadwalSection['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="jadwal-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Jadwal</label>
                        <input id="jadwal-section-judul" name="jadwal_section[judul]" type="text" required value="{{ old('jadwal_section.judul', $jadwalSection['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    @foreach ($jadwalPengaliran as $index => $item)
                        @php
                            $currentStatus = old("jadwal_pengaliran.{$index}.status", $item['status']);
                        @endphp
                        <div class="p-3.5 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                <input type="text" name="jadwal_pengaliran[{{ $index }}][wilayah]" aria-label="Nama wilayah {{ $index + 1 }}" required value="{{ old("jadwal_pengaliran.{$index}.wilayah", $item['wilayah']) }}" class="sm:col-span-5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 font-headline text-label-lg text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                <select name="jadwal_pengaliran[{{ $index }}][status]" aria-label="Status {{ $item['wilayah'] }}" class="sm:col-span-3 rounded border border-light-outline-variant bg-light-surface-container-lowest pl-2.5 pr-7 py-1 font-body text-label-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    <option value="Pemeliharaan" @selected($currentStatus === 'Pemeliharaan')>Pemeliharaan</option>
                                    <option value="Gangguan" @selected($currentStatus === 'Gangguan')>Gangguan</option>
                                    <option value="Normal" @selected($currentStatus === 'Normal')>Normal</option>
                                    <option value="Bergilir" @selected($currentStatus === 'Bergilir')>Bergilir</option>
                                </select>
                                <input type="text" name="jadwal_pengaliran[{{ $index }}][diperbarui]" aria-label="Tanggal diperbarui {{ $item['wilayah'] }}" placeholder="Otomatis hari ini" value="{{ old("jadwal_pengaliran.{$index}.diperbarui", '') }}" class="sm:col-span-4 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 font-body text-label-sm text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <textarea name="jadwal_pengaliran[{{ $index }}][keterangan]" rows="{{ str_contains((string) old("jadwal_pengaliran.{$index}.keterangan", $item['keterangan']), "\n") ? 6 : 2 }}" aria-label="Keterangan {{ $item['wilayah'] }}" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old("jadwal_pengaliran.{$index}.keterangan", $item['keterangan']) }}</textarea>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 8. Alur Pendaftaran Pasang Baru -->
            <section data-editor-section="alur pendaftaran pasang baru berkas survei pembayaran instalasi meteran" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">9. Alur Pendaftaran Pasang Baru (4 Tahap)</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="pasang-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas</label>
                        <input id="pasang-section-badge" name="pasang_baru_section[badge]" type="text" required value="{{ old('pasang_baru_section.badge', $pasangBaruSection['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="pasang-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian</label>
                        <input id="pasang-section-judul" name="pasang_baru_section[judul]" type="text" required value="{{ old('pasang_baru_section.judul', $pasangBaruSection['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="pasang-section-cta" class="font-body text-label-sm text-light-on-surface-variant">Teks Tombol Ajukan</label>
                        <input id="pasang-section-cta" name="pasang_baru_section[cta_label]" type="text" required value="{{ old('pasang_baru_section.cta_label', $pasangBaruSection['cta_label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>

                @foreach ($pasangBaru as $index => $step)
                    <div class="p-3 rounded border border-light-outline-variant bg-light-surface-container-low/40 flex flex-col gap-2">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div class="flex flex-col gap-1">
                                <label for="pasang-baru-{{ $index + 1 }}-tahap" class="font-body text-label-sm text-light-on-surface-variant">Label Tahap {{ $index + 1 }}</label>
                                <input id="pasang-baru-{{ $index + 1 }}-tahap" name="pasang_baru[{{ $index }}][tahap]" type="text" required value="{{ old("pasang_baru.{$index}.tahap", $step['tahap']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-label-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="pasang-baru-{{ $index + 1 }}-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Tahap {{ $index + 1 }}</label>
                                <input id="pasang-baru-{{ $index + 1 }}-judul" name="pasang_baru[{{ $index }}][judul]" type="text" required value="{{ old("pasang_baru.{$index}.judul", $step['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="pasang-baru-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Keterangan Tahap {{ $index + 1 }}</label>
                            <input id="pasang-baru-{{ $index + 1 }}" name="pasang_baru[{{ $index }}][deskripsi]" type="text" required value="{{ old("pasang_baru.{$index}.deskripsi", $step['deskripsi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </div>
                @endforeach
            </section>
        </div>

        <!-- Bottom Save Action Bar -->
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">info</span>
                <span id="save-status-msg" class="font-body text-body-md">
                    {{ session('status', 'Perubahan langsung diperbarui ke halaman Info Pelanggan situs publik.') }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="action" value="draft" id="save-draft-btn" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus:outline-none focus:ring-2 focus:ring-light-primary/20 transition-colors">
                    Simpan Draf
                </button>
                <button type="submit" name="action" value="publish" class="inline-flex items-center gap-2 px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan &amp; Terbitkan Info Pelanggan</span>
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
