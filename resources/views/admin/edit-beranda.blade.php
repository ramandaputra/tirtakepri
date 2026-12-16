@php
    $hero = $content['hero'];
    $quickServices = $content['quick_services'];
    $infoPelanggan = $content['info_pelanggan'];
    $profil = $content['profil'];
    $waduk = $content['waduk'];
    $mitra = $content['mitra'];
    $beritaSection = $content['berita_section'];
    $kontakSection = $content['kontak_section'];
    $mitraItems = old('mitra.items', $mitra['items']);
@endphp

<x-layouts.admin
    title="Edit Beranda — Control Panel CMS Tirta Kepri"
    active-nav="beranda"
    :record-status="$recordStatus"
    search-placeholder="Cari bagian hero, layanan cepat, waduk, mitra, atau kontak..."
    search-aria-label="Cari bagian editor beranda"
    page-title="Edit Konten Halaman Beranda"
    page-description="Kelola hero banner, 4 layanan cepat, info pelanggan, profil singkat, tinggi muka air 4 waduk, mitra, tajuk berita, dan pengantar kontak."
    :preview-url="route('home')"
    preview-label="Pratinjau Beranda"
>

                <form id="edit-beranda-form" method="POST" action="{{ route('admin.beranda.update') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
                    @csrf
                    @method('PUT')

                    <!-- Section 1: Hero Banner Utama -->
                    <section data-editor-section="hero banner headline tombol cta" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">1. Hero Banner Utama</h2>
                            <span class="px-2.5 py-1 rounded bg-light-primary-container text-light-on-primary-container font-body text-label-sm">Bagian Atas</span>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div class="lg:col-span-2 flex flex-col gap-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label for="hero-badge" class="font-body text-label-lg text-light-on-surface">Badge / Label Atas</label>
                                        <input id="hero-badge" name="hero[badge]" type="text" required value="{{ old('hero.badge', $hero['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label for="hero-headline" class="font-body text-label-lg text-light-on-surface">Judul Utama Hero</label>
                                        <input id="hero-headline" name="hero[headline]" type="text" required value="{{ old('hero.headline', $hero['headline']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label for="hero-subheadline" class="font-body text-label-lg text-light-on-surface">Subjudul / Deskripsi Hero</label>
                                    <textarea id="hero-subheadline" name="hero[subheadline]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('hero.subheadline', $hero['subheadline']) }}</textarea>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label for="hero-cta-1" class="font-body text-label-lg text-light-on-surface">Teks Tombol Utama</label>
                                        <input id="hero-cta-1" name="hero[cta_1]" type="text" required value="{{ old('hero.cta_1', $hero['cta_1']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label for="hero-cta-2" class="font-body text-label-lg text-light-on-surface">Teks Tombol Sekunder</label>
                                        <input id="hero-cta-2" name="hero[cta_2]" type="text" required value="{{ old('hero.cta_2', $hero['cta_2']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            <!-- Hero Image Preview -->
                            <div class="flex flex-col gap-2.5">
                                <span class="font-body text-label-lg text-light-on-surface">Gambar Latar Hero</span>
                                <div class="rounded border border-light-outline-variant overflow-hidden bg-light-surface-container-low">
                                    <img data-image-preview="hero-image-input" src="{{ $hero['image'] }}" alt="Instalasi Pengolahan Air Tirta Kepri" class="w-full h-40 object-cover">
                                </div>
                                <input id="hero-image-input" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                <label for="hero-image-input" class="cursor-pointer inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus-within:ring-2 focus-within:ring-light-primary/20 transition-colors">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
                                    <span>Ganti Foto Hero</span>
                                </label>
                            </div>
                        </div>
                    </section>

                    <!-- Section 2: 4 Kartu Layanan Cepat -->
                    <section data-editor-section="layanan cepat cek tagihan pasang baru lapor gangguan tinggi muka air" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">2. 4 Kartu Layanan Cepat</h2>
                            <span class="font-body text-label-sm text-light-on-surface-variant">Akses Pintas Pelanggan</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($quickServices as $index => $service)
                                <div class="p-4 rounded border border-light-outline-variant bg-light-surface-container-low/50 flex flex-col gap-3">
                                    <div class="flex items-center justify-between">
                                        <span class="font-headline text-label-lg text-light-primary">Kartu {{ $index + 1 }}</span>
                                        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">{{ $service['icon'] ?? 'water' }}</span>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <label for="layanan-{{ $index + 1 }}-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Layanan</label>
                                        <input id="layanan-{{ $index + 1 }}-judul" name="quick_services[{{ $index }}][title]" type="text" required value="{{ old("quick_services.{$index}.title", $service['title']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <label for="layanan-{{ $index + 1 }}-desc" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Singkat</label>
                                        <input id="layanan-{{ $index + 1 }}-desc" name="quick_services[{{ $index }}][description]" type="text" required value="{{ old("quick_services.{$index}.description", $service['description']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Section 3: Widget Info Pelanggan & Gangguan Terkini -->
                    <section data-editor-section="info pelanggan gangguan periode tagihan status distribusi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">3. Ringkasan Info Pelanggan &amp; Gangguan</h2>
                            <div class="flex items-center gap-2">
                                <label for="info-periode" class="font-body text-label-sm text-light-on-surface-variant">Periode Tagihan:</label>
                                <input id="info-periode" name="info_pelanggan[periode]" type="text" required value="{{ old('info_pelanggan.periode', $infoPelanggan['periode']) }}" class="w-40 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1 font-body text-label-lg text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label for="info-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                                <input id="info-badge" name="info_pelanggan[badge]" type="text" required value="{{ old('info_pelanggan.badge', $infoPelanggan['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="info-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Info Pelanggan</label>
                                <input id="info-judul" name="info_pelanggan[judul]" type="text" required value="{{ old('info_pelanggan.judul', $infoPelanggan['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="md:col-span-2 flex flex-col gap-1.5">
                                <label for="info-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Pengantar Cek Tagihan &amp; Distribusi</label>
                                <textarea id="info-deskripsi" name="info_pelanggan[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('info_pelanggan.deskripsi', $infoPelanggan['deskripsi']) }}</textarea>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="info-gangguan-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Kartu Gangguan &amp; Giliran</label>
                                <input id="info-gangguan-judul" name="info_pelanggan[gangguan_judul]" type="text" required value="{{ old('info_pelanggan.gangguan_judul', $infoPelanggan['gangguan_judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="info-gangguan-subjudul" class="font-body text-label-sm text-light-on-surface-variant">Subjudul Kartu Gangguan</label>
                                <input id="info-gangguan-subjudul" name="info_pelanggan[gangguan_subjudul]" type="text" required value="{{ old('info_pelanggan.gangguan_subjudul', $infoPelanggan['gangguan_subjudul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        </div>

                        <div class="flex flex-col gap-3">
                            @foreach ($infoPelanggan['advisories'] as $index => $advisory)
                                @php
                                    $selectedStatus = old("info_pelanggan.advisories.{$index}.status", $advisory['status']);
                                @endphp
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 p-3.5 rounded border border-light-outline-variant bg-light-surface-container-low/40 items-start">
                                    <div class="md:col-span-4 flex flex-col gap-1">
                                        <label for="distribusi-{{ $index + 1 }}-wilayah" class="font-body text-label-sm text-light-on-surface-variant">Wilayah / Topik</label>
                                        <input id="distribusi-{{ $index + 1 }}-wilayah" name="info_pelanggan[advisories][{{ $index }}][wilayah]" type="text" required value="{{ old("info_pelanggan.advisories.{$index}.wilayah", $advisory['wilayah']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                    <div class="md:col-span-3 flex flex-col gap-1">
                                        <label for="distribusi-{{ $index + 1 }}-status" class="font-body text-label-sm text-light-on-surface-variant">Status</label>
                                        <select id="distribusi-{{ $index + 1 }}-status" name="info_pelanggan[advisories][{{ $index }}][status]" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-3 pr-8 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                            <option value="Pemeliharaan" @selected($selectedStatus === 'Pemeliharaan')>Pemeliharaan</option>
                                            <option value="Gangguan" @selected($selectedStatus === 'Gangguan')>Gangguan</option>
                                            <option value="Normal" @selected($selectedStatus === 'Normal')>Normal</option>
                                            <option value="Info" @selected($selectedStatus === 'Info')>Info</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-5 flex flex-col gap-1">
                                        <label for="distribusi-{{ $index + 1 }}-ket" class="font-body text-label-sm text-light-on-surface-variant">Ringkasan Keterangan</label>
                                        <textarea id="distribusi-{{ $index + 1 }}-ket" name="info_pelanggan[advisories][{{ $index }}][keterangan]" rows="{{ str_contains((string) old("info_pelanggan.advisories.{$index}.keterangan", $advisory['keterangan']), "\n") ? 6 : 2 }}" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old("info_pelanggan.advisories.{$index}.keterangan", $advisory['keterangan']) }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Section 4 & 5: Profil Singkat & Tinggi Muka Air 4 Waduk -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- Section 4: Profil Singkat Perusahaan -->
                        <section data-editor-section="profil singkat perusahaan metrik sambungan aktif kepatuhan mutu" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">4. Profil Singkat &amp; 3 Metrik Kunci</h2>

                            <div class="flex items-center gap-4">
                                <img data-image-preview="profil-image-input" src="{{ $profil['image'] }}" alt="Reservoir Tirta Kepri" class="w-24 h-16 rounded object-cover border border-light-outline-variant shrink-0">
                                <input id="profil-image-input" name="profil_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                <label for="profil-image-input" class="cursor-pointer inline-flex items-center gap-2 px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus-within:ring-2 focus-within:ring-light-primary/20 transition-colors">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">image</span>
                                    <span>Ganti Foto Profil</span>
                                </label>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="profil-singkat-badge" class="font-body text-label-lg text-light-on-surface">Label Atas Bagian</label>
                                <input id="profil-singkat-badge" name="profil[badge]" type="text" required value="{{ old('profil.badge', $profil['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="profil-singkat-judul" class="font-body text-label-lg text-light-on-surface">Judul Bagian</label>
                                <input id="profil-singkat-judul" name="profil[judul]" type="text" required value="{{ old('profil.judul', $profil['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="profil-singkat-isi" class="font-body text-label-lg text-light-on-surface">Paragraf Ringkasan</label>
                                <textarea id="profil-singkat-isi" name="profil[isi]" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('profil.isi', $profil['isi']) }}</textarea>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="profil-singkat-isi-sekunder" class="font-body text-label-lg text-light-on-surface">Paragraf Lanjutan</label>
                                <textarea id="profil-singkat-isi-sekunder" name="profil[isi_sekunder]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('profil.isi_sekunder', $profil['isi_sekunder']) }}</textarea>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="profil-metrics-judul" class="font-body text-label-lg text-light-on-surface">Pengantar Metrik Pelanggan</label>
                                <input id="profil-metrics-judul" name="profil[metrics_judul]" type="text" required value="{{ old('profil.metrics_judul', $profil['metrics_judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                                @foreach ($profil['metrics'] as $index => $metric)
                                    <div class="flex flex-col gap-1">
                                        <label for="metrik-{{ $index + 1 }}-val" class="font-body text-label-sm text-light-on-surface-variant">Metrik {{ $index + 1 }}</label>
                                        <input id="metrik-{{ $index + 1 }}-val" name="profil[metrics][{{ $index }}][value]" type="text" required value="{{ old("profil.metrics.{$index}.value", $metric['value']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                        <input aria-label="Label metrik {{ $index + 1 }}" name="profil[metrics][{{ $index }}][label]" type="text" required value="{{ old("profil.metrics.{$index}.label", $metric['label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-body text-label-sm text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- Section 5: Tinggi Muka Air 4 Waduk -->
                        <section data-editor-section="waduk tadah hujan tinggi muka air 4 waduk sei pulai sei gesek sei jago kolong enam" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">5. Tinggi Muka Air 4 Waduk</h2>

                            <div class="flex flex-col gap-1.5">
                                <label for="waduk-badge" class="font-body text-label-lg text-light-on-surface">Badge Bagian Waduk</label>
                                <input id="waduk-badge" name="waduk[badge]" type="text" required value="{{ old('waduk.badge', $waduk['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="waduk-judul" class="font-body text-label-lg text-light-on-surface">Judul Bagian Waduk</label>
                                <input id="waduk-judul" name="waduk[judul]" type="text" required value="{{ old('waduk.judul', $waduk['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="waduk-desc" class="font-body text-label-lg text-light-on-surface">Deskripsi Singkat</label>
                                <textarea id="waduk-desc" name="waduk[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('waduk.deskripsi', $waduk['deskripsi']) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                @foreach ($waduk['items'] as $index => $item)
                                    @php
                                        $wadukStatus = old("waduk.items.{$index}.status", $item['status']);
                                    @endphp
                                    <div class="p-3 rounded border border-light-outline-variant bg-light-surface-container-low/40 flex flex-col gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <img data-image-preview="waduk-image-input-{{ $index }}" src="{{ $item['image'] }}" alt="{{ $item['nama'] }}" class="w-16 h-12 rounded object-cover border border-light-outline-variant shrink-0">
                                            <input id="waduk-image-input-{{ $index }}" name="waduk_images[{{ $index }}]" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                            <label for="waduk-image-input-{{ $index }}" class="cursor-pointer inline-flex items-center gap-1 px-2.5 py-1 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">image</span>
                                                <span>Ganti Foto</span>
                                            </label>
                                        </div>

                                        <div class="flex flex-col gap-1">
                                            <label for="waduk-{{ $index }}-nama" class="font-body text-label-sm text-light-on-surface-variant">Nama Waduk {{ $index + 1 }}</label>
                                            <input id="waduk-{{ $index }}-nama" name="waduk[items][{{ $index }}][nama]" type="text" required value="{{ old("waduk.items.{$index}.nama", $item['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div class="flex flex-col gap-1">
                                                <label for="waduk-{{ $index }}-tma" class="font-body text-label-sm text-light-on-surface-variant">Tinggi Muka Air</label>
                                                <input id="waduk-{{ $index }}-tma" name="waduk[items][{{ $index }}][tinggi_muka_air]" type="text" required value="{{ old("waduk.items.{$index}.tinggi_muka_air", $item['tinggi_muka_air']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 font-mono text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label for="waduk-{{ $index }}-status" class="font-body text-label-sm text-light-on-surface-variant">Status</label>
                                                <select id="waduk-{{ $index }}-status" name="waduk[items][{{ $index }}][status]" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2 py-1 font-body text-label-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                                    <option value="Normal" @selected($wadukStatus === 'Normal')>Normal</option>
                                                    <option value="Siaga" @selected($wadukStatus === 'Siaga')>Siaga</option>
                                                    <option value="Kritis" @selected($wadukStatus === 'Kritis')>Kritis</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                    </div>

                    <!-- Section 6: Mitra Kami (Slideshow Logo) -->
                    <section data-editor-section="mitra kami slideshow logo partner kerja sama" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="font-headline text-headline-sm text-light-on-surface">6. Mitra Kami (Slideshow Logo)</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant">Kelola judul pengantar dan daftar logo mitra yang tampil bergantian di beranda.</p>
                            </div>
                            <button type="button" id="add-mitra-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-body text-label-lg hover:bg-light-surface-container transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                                <span>Tambah Mitra</span>
                            </button>
                        </div>

                        <input type="hidden" name="mitra[has_items]" value="1">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label for="mitra-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                                <input id="mitra-badge" name="mitra[badge]" type="text" required value="{{ old('mitra.badge', $mitra['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label for="mitra-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Mitra</label>
                                <input id="mitra-judul" name="mitra[judul]" type="text" required value="{{ old('mitra.judul', $mitra['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="md:col-span-2 flex flex-col gap-1.5">
                                <label for="mitra-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Singkat Mitra</label>
                                <textarea id="mitra-deskripsi" name="mitra[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('mitra.deskripsi', $mitra['deskripsi']) }}</textarea>
                            </div>
                        </div>

                        <div id="mitra-items-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach ($mitraItems as $index => $partner)
                                @php
                                    $partnerImage = old("mitra.items.{$index}.existing_image", $partner['existing_image'] ?? ($partner['image'] ?? '/images/logo.png'));
                                @endphp
                                <div data-mitra-card data-mitra-index="{{ $index }}" class="p-3.5 rounded border border-light-outline-variant bg-light-surface-container-low/40 flex flex-col gap-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-body text-label-sm text-light-on-surface-variant">Mitra {{ $loop->iteration }}</span>
                                        <button type="button" data-remove-mitra class="inline-flex items-center gap-1 text-light-error font-body text-label-sm hover:underline">
                                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-20 h-12 rounded bg-light-surface-container-lowest border border-light-outline-variant p-1.5 flex items-center justify-center shrink-0">
                                            <img data-image-preview="mitra-image-input-{{ $index }}" src="{{ $partnerImage }}" alt="{{ $partner['nama'] ?? 'Logo Mitra' }}" class="max-h-full max-w-full object-contain">
                                        </div>
                                        <input type="hidden" name="mitra[items][{{ $index }}][existing_image]" value="{{ $partnerImage }}">
                                        <input id="mitra-image-input-{{ $index }}" name="mitra_images[{{ $index }}]" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                        <label for="mitra-image-input-{{ $index }}" class="cursor-pointer inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">image</span>
                                            <span>Ganti Logo</span>
                                        </label>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <label for="mitra-{{ $index }}-nama" class="font-body text-label-sm text-light-on-surface-variant">Nama Mitra</label>
                                        <input id="mitra-{{ $index }}-nama" name="mitra[items][{{ $index }}][nama]" type="text" required value="{{ old("mitra.items.{$index}.nama", $partner['nama'] ?? '') }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Section 7 & 8: Tajuk Bagian Berita & Kontak Beranda -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <section data-editor-section="berita pengumuman beranda kabar terbaru arsip" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-headline text-headline-sm text-light-on-surface">7. Tajuk Bagian Berita Beranda</h2>
                                <a href="{{ route('admin.berita.index') }}" class="font-body text-label-sm text-light-primary hover:underline">Kelola Artikel Berita</a>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="berita-section-badge" class="font-body text-label-lg text-light-on-surface">Label Atas Bagian</label>
                                <input id="berita-section-badge" name="berita_section[badge]" type="text" required value="{{ old('berita_section.badge', $beritaSection['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="berita-section-judul" class="font-body text-label-lg text-light-on-surface">Judul Bagian Berita</label>
                                <input id="berita-section-judul" name="berita_section[judul]" type="text" required value="{{ old('berita_section.judul', $beritaSection['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="berita-section-cta" class="font-body text-label-lg text-light-on-surface">Teks Tautan Arsip</label>
                                <input id="berita-section-cta" name="berita_section[cta_label]" type="text" required value="{{ old('berita_section.cta_label', $beritaSection['cta_label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        </section>

                        <section data-editor-section="kontak pengaduan beranda pusat layanan formulir" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-headline text-headline-sm text-light-on-surface">8. Bagian Kontak &amp; Pengaduan Beranda</h2>
                                <a href="{{ route('admin.kontak.edit') }}" class="font-body text-label-sm text-light-primary hover:underline">Edit Alamat &amp; Nomor</a>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex flex-col gap-1.5">
                                    <label for="kontak-section-badge" class="font-body text-label-lg text-light-on-surface">Label Atas Bagian</label>
                                    <input id="kontak-section-badge" name="kontak_section[badge]" type="text" required value="{{ old('kontak_section.badge', $kontakSection['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label for="kontak-section-form-judul" class="font-body text-label-lg text-light-on-surface">Judul Kotak Formulir</label>
                                    <input id="kontak-section-form-judul" name="kontak_section[form_judul]" type="text" required value="{{ old('kontak_section.form_judul', $kontakSection['form_judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="kontak-section-judul" class="font-body text-label-lg text-light-on-surface">Judul Bagian Kontak</label>
                                <input id="kontak-section-judul" name="kontak_section[judul]" type="text" required value="{{ old('kontak_section.judul', $kontakSection['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="kontak-section-deskripsi" class="font-body text-label-lg text-light-on-surface">Deskripsi Pengantar</label>
                                <textarea id="kontak-section-deskripsi" name="kontak_section[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('kontak_section.deskripsi', $kontakSection['deskripsi']) }}</textarea>
                            </div>
                        </section>
                    </div>

                    <!-- Bottom Action Bar -->
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">info</span>
                            <span id="save-status-msg" class="font-body text-body-md">
                                {{ session('status', 'Perubahan langsung diperbarui ke halaman Beranda situs publik.') }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" name="action" value="draft" id="save-draft-btn" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus:outline-none focus:ring-2 focus:ring-light-primary/20 transition-colors">
                                Simpan Draf
                            </button>
                            <button type="submit" name="action" value="publish" class="inline-flex items-center gap-2 px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary/90 focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">publish</span>
                                <span>Simpan &amp; Terbitkan Beranda</span>
                            </button>
                        </div>
                    </div>

                </form>

                <script>
                    (function () {
                        const grid = document.getElementById('mitra-items-grid');
                        const addBtn = document.getElementById('add-mitra-btn');
                        if (!grid || !addBtn) return;

                        let nextIndex = {{ count($mitraItems) ? max(array_map('intval', array_keys($mitraItems))) + 1 : 0 }};

                        grid.addEventListener('click', (event) => {
                            const removeBtn = event.target.closest('[data-remove-mitra]');
                            if (!removeBtn) return;
                            const card = removeBtn.closest('[data-mitra-card]');
                            if (card) card.remove();
                        });

                        grid.addEventListener('change', (event) => {
                            const input = event.target;
                            if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.files?.[0]) return;
                            const preview = grid.querySelector(`[data-image-preview="${input.id}"]`);
                            if (!(preview instanceof HTMLImageElement)) return;
                            const reader = new FileReader();
                            reader.onload = () => {
                                if (typeof reader.result === 'string') {
                                    preview.src = reader.result;
                                }
                            };
                            reader.readAsDataURL(input.files[0]);
                        });

                        addBtn.addEventListener('click', () => {
                            const idx = nextIndex++;
                            const wrapper = document.createElement('div');
                            wrapper.setAttribute('data-mitra-card', '');
                            wrapper.setAttribute('data-mitra-index', String(idx));
                            wrapper.className = 'p-3.5 rounded border border-light-outline-variant bg-light-surface-container-low/40 flex flex-col gap-3';
                            wrapper.innerHTML = `
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-body text-label-sm text-light-on-surface-variant">Mitra Baru</span>
                                    <button type="button" data-remove-mitra class="inline-flex items-center gap-1 text-light-error font-body text-label-sm hover:underline">
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-20 h-12 rounded bg-light-surface-container-lowest border border-light-outline-variant p-1.5 flex items-center justify-center shrink-0">
                                        <img data-image-preview="mitra-image-input-${idx}" src="/images/logo.png" alt="Logo Mitra Baru" class="max-h-full max-w-full object-contain">
                                    </div>
                                    <input type="hidden" name="mitra[items][${idx}][existing_image]" value="/images/logo.png">
                                    <input id="mitra-image-input-${idx}" name="mitra_images[${idx}]" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                    <label for="mitra-image-input-${idx}" class="cursor-pointer inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">image</span>
                                        <span>Pilih Logo</span>
                                    </label>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="mitra-${idx}-nama" class="font-body text-label-sm text-light-on-surface-variant">Nama Mitra</label>
                                    <input id="mitra-${idx}-nama" name="mitra[items][${idx}][nama]" type="text" required placeholder="Nama instansi / mitra" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </div>
                            `;
                            grid.appendChild(wrapper);
                            wrapper.querySelector('input[type="text"]')?.focus();
                        });
                    })();
                </script>
</x-layouts.admin>
