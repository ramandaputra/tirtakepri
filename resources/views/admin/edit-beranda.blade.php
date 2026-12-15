@php
    $hero = $content['hero'];
    $quickServices = $content['quick_services'];
    $infoPelanggan = $content['info_pelanggan'];
    $profil = $content['profil'];
    $waduk = $content['waduk'];
@endphp

<x-layouts.admin
    title="Edit Beranda — Control Panel CMS Tirta Kepri"
    active-nav="beranda"
    :record-status="$recordStatus"
    search-placeholder="Cari bagian hero, layanan cepat, atau waduk..."
    search-aria-label="Cari bagian editor beranda"
    page-title="Edit Konten Halaman Beranda"
    page-description="Kelola hero banner utama, 4 kartu layanan cepat, ringkasan info pelanggan, profil singkat, serta tinggi muka air 4 waduk."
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
                    <section data-editor-section="info pelanggan gangguan terkini periode tagihan status distribusi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">3. Ringkasan Info Pelanggan &amp; Gangguan</h2>
                            <div class="flex items-center gap-2">
                                <label for="info-periode" class="font-body text-label-sm text-light-on-surface-variant">Periode Tagihan:</label>
                                <input id="info-periode" name="info_pelanggan[periode]" type="text" required value="{{ old('info_pelanggan.periode', $infoPelanggan['periode']) }}" class="w-40 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1 font-body text-label-lg text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        </div>

                        <div class="flex flex-col gap-3">
                            @foreach ($infoPelanggan['advisories'] as $index => $advisory)
                                @php
                                    $selectedStatus = old("info_pelanggan.advisories.{$index}.status", $advisory['status']);
                                @endphp
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 p-3.5 rounded border border-light-outline-variant bg-light-surface-container-low/40 items-center">
                                    <div class="md:col-span-4 flex flex-col gap-1">
                                        <label for="distribusi-{{ $index + 1 }}-wilayah" class="font-body text-label-sm text-light-on-surface-variant">Wilayah / Topik</label>
                                        <input id="distribusi-{{ $index + 1 }}-wilayah" name="info_pelanggan[advisories][{{ $index }}][wilayah]" type="text" required value="{{ old("info_pelanggan.advisories.{$index}.wilayah", $advisory['wilayah']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    </div>
                                    <div class="md:col-span-3 flex flex-col gap-1">
                                        <label for="distribusi-{{ $index + 1 }}-status" class="font-body text-label-sm text-light-on-surface-variant">Status</label>
                                        <select id="distribusi-{{ $index + 1 }}-status" name="info_pelanggan[advisories][{{ $index }}][status]" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-3 pr-8 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                            <option value="Pemeliharaan" @selected($selectedStatus === 'Pemeliharaan')>Pemeliharaan</option>
                                            <option value="Normal" @selected($selectedStatus === 'Normal')>Normal</option>
                                            <option value="Info" @selected($selectedStatus === 'Info')>Info</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-5 flex flex-col gap-1">
                                        <label for="distribusi-{{ $index + 1 }}-ket" class="font-body text-label-sm text-light-on-surface-variant">Ringkasan Keterangan</label>
                                        <input id="distribusi-{{ $index + 1 }}-ket" name="info_pelanggan[advisories][{{ $index }}][keterangan]" type="text" required value="{{ old("info_pelanggan.advisories.{$index}.keterangan", $advisory['keterangan']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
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
                                <label for="profil-singkat-judul" class="font-body text-label-lg text-light-on-surface">Judul Bagian</label>
                                <input id="profil-singkat-judul" name="profil[judul]" type="text" required value="{{ old('profil.judul', $profil['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="profil-singkat-isi" class="font-body text-label-lg text-light-on-surface">Paragraf Ringkasan</label>
                                <textarea id="profil-singkat-isi" name="profil[isi]" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('profil.isi', $profil['isi']) }}</textarea>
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

                                        <div class="flex flex-col gap-1">
                                            <label for="waduk-{{ $index }}-lokasi" class="font-body text-label-sm text-light-on-surface-variant">Lokasi</label>
                                            <input id="waduk-{{ $index }}-lokasi" name="waduk[items][{{ $index }}][lokasi]" type="text" required value="{{ old("waduk.items.{$index}.lokasi", $item['lokasi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 font-body text-label-sm text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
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
</x-layouts.admin>
