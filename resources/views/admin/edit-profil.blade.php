@php
    $banner = $content['banner'];
    $identitas = $content['identitas'];
    $visiMisi = $content['visi_misi'];
    $direksi = $content['direksi'];
    $infrastruktur = $content['infrastruktur'];
@endphp

<x-layouts.admin
    title="Edit Profil — Control Panel CMS Tirta Kepri"
    active-nav="profil"
    :record-status="$recordStatus"
    search-placeholder="Cari bagian banner, sejarah, visi misi, direksi, atau unit..."
    search-aria-label="Cari bagian editor profil"
    page-title="Edit Halaman Profil"
    page-description="Sunting seluruh bagian halaman Profil: Banner Halaman, Sejarah & Identitas, Visi & Misi, Direktur Utama & 6 Bidang, dan Unit Produksi."
    :preview-url="route('profil')"
    preview-label="Pratinjau Profil"
>
    <form id="edit-profil-form" method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @csrf
        @method('PUT')

        <!-- Banner Halaman Profil -->
        <section data-editor-section="banner header halaman profil breadcrumb deskripsi" class="lg:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Banner Halaman Profil</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="profil-banner-breadcrumb" class="font-body text-label-sm text-light-on-surface-variant">Teks Breadcrumb</label>
                    <input id="profil-banner-breadcrumb" name="banner[breadcrumb]" type="text" required value="{{ old('banner.breadcrumb', $banner['breadcrumb']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="profil-banner-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Utama Banner</label>
                    <input id="profil-banner-judul" name="banner[judul]" type="text" required value="{{ old('banner.judul', $banner['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-3 flex flex-col gap-1.5">
                    <label for="profil-banner-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Singkat Banner</label>
                    <textarea id="profil-banner-deskripsi" name="banner[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('banner.deskripsi', $banner['deskripsi']) }}</textarea>
                </div>
            </div>
        </section>

        <!-- 1. Sejarah & Identitas Perusahaan -->
        <section data-editor-section="sejarah identitas perusahaan tahun berdiri pelanggan aktif produksi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">1. Sejarah &amp; Identitas Perusahaan</h2>

            <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                <div class="flex flex-col gap-2 shrink-0">
                    <img data-image-preview="identitas-image-input" src="{{ $identitas['image'] }}" alt="Foto Kantor Pusat Tirta Kepri" class="w-28 h-20 rounded-md object-cover border border-light-outline-variant">
                    <input id="identitas-image-input" name="identitas_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    <label for="identitas-image-input" class="cursor-pointer inline-flex items-center justify-center gap-1 px-2.5 py-1 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">upload</span>
                        <span>Ganti Foto</span>
                    </label>
                </div>

                <div class="flex-1 flex flex-col gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="identitas-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                        <input id="identitas-badge" name="identitas[badge]" type="text" required value="{{ old('identitas.badge', $identitas['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="identitas-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Tentang Kami</label>
                        <input id="identitas-judul" name="identitas[judul]" type="text" required value="{{ old('identitas.judul', $identitas['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="identitas-deskripsi" class="font-body text-label-lg text-light-on-surface">Deskripsi Tentang Kami</label>
                <textarea id="identitas-deskripsi" name="identitas[deskripsi]" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('identitas.deskripsi', $identitas['deskripsi']) }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="identitas-deskripsi-sekunder" class="font-body text-label-lg text-light-on-surface">Paragraf Lanjutan</label>
                <textarea id="identitas-deskripsi-sekunder" name="identitas[deskripsi_sekunder]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('identitas.deskripsi_sekunder', $identitas['deskripsi_sekunder']) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="flex flex-col gap-1">
                    <label for="identitas-tahun" class="font-body text-label-sm text-light-on-surface-variant">Metrik 1</label>
                    <input id="identitas-tahun" name="identitas[tahun_berdiri]" type="text" required value="{{ old('identitas.tahun_berdiri', $identitas['tahun_berdiri']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <input aria-label="Label metrik tahun berdiri" name="identitas[tahun_berdiri_label]" type="text" required value="{{ old('identitas.tahun_berdiri_label', $identitas['tahun_berdiri_label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-body text-label-sm text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="identitas-pelanggan" class="font-body text-label-sm text-light-on-surface-variant">Metrik 2</label>
                    <input id="identitas-pelanggan" name="identitas[pelanggan_aktif]" type="text" required value="{{ old('identitas.pelanggan_aktif', $identitas['pelanggan_aktif']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <input aria-label="Label metrik pelanggan aktif" name="identitas[pelanggan_aktif_label]" type="text" required value="{{ old('identitas.pelanggan_aktif_label', $identitas['pelanggan_aktif_label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-body text-label-sm text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="identitas-produksi" class="font-body text-label-sm text-light-on-surface-variant">Metrik 3</label>
                    <input id="identitas-produksi" name="identitas[kapasitas_produksi]" type="text" required value="{{ old('identitas.kapasitas_produksi', $identitas['kapasitas_produksi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <input aria-label="Label metrik wilayah layanan" name="identitas[kapasitas_produksi_label]" type="text" required value="{{ old('identitas.kapasitas_produksi_label', $identitas['kapasitas_produksi_label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-body text-label-sm text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>
        </section>

        <!-- 2. Visi & Misi Perusahaan -->
        <section data-editor-section="visi misi perusahaan poin standar" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">2. Visi &amp; Misi Perusahaan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex flex-col gap-1">
                    <label for="visi-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                    <input id="visi-section-badge" name="visi_misi[section_badge]" type="text" required value="{{ old('visi_misi.section_badge', $visiMisi['section_badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="visi-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian</label>
                    <input id="visi-section-judul" name="visi_misi[section_judul]" type="text" required value="{{ old('visi_misi.section_judul', $visiMisi['section_judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="visi-perusahaan" class="font-body text-label-lg text-light-on-surface">Visi Perusahaan</label>
                <textarea id="visi-perusahaan" name="visi_misi[visi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('visi_misi.visi', $visiMisi['visi']) }}</textarea>
            </div>

            <div class="flex flex-col gap-2">
                <span class="font-body text-label-lg text-light-on-surface">Poin Misi Perusahaan ({{ count($visiMisi['misi']) }} Poin)</span>
                @foreach ($visiMisi['misi'] as $index => $misiItem)
                    <input id="misi-poin-{{ $index + 1 }}" type="text" name="visi_misi[misi][{{ $index }}]" aria-label="Misi {{ $index + 1 }}" required value="{{ old("visi_misi.misi.{$index}", $misiItem) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                @endforeach
            </div>
        </section>

        <!-- 3. Direktur Utama & Bidang -->
        <section data-editor-section="direktur utama sambutan bidang operasional" class="lg:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
            <h2 class="font-headline text-headline-sm text-light-on-surface">3. Direktur Utama &amp; 6 Bidang Operasional</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="direksi-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                    <input id="direksi-section-badge" name="direksi[section_badge]" type="text" required value="{{ old('direksi.section_badge', $direksi['section_badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="direksi-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian</label>
                    <input id="direksi-section-judul" name="direksi[section_judul]" type="text" required value="{{ old('direksi.section_judul', $direksi['section_judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-4">
                    <div class="flex items-start gap-4">
                        <div class="flex flex-col gap-2 shrink-0">
                            <img data-image-preview="direksi-image-input" src="{{ $direksi['image'] }}" alt="Foto Direktur Utama" class="w-20 h-20 rounded-md object-cover object-top border border-light-outline-variant">
                            <input id="direksi-image-input" name="direksi_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                            <label for="direksi-image-input" class="cursor-pointer inline-flex items-center justify-center gap-1 px-2 py-1 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">upload</span>
                                <span>Ganti Foto</span>
                            </label>
                        </div>

                        <div class="flex-1 flex flex-col gap-1.5">
                            <label for="direksi-nama" class="font-body text-label-sm text-light-on-surface-variant">Nama Direktur Utama</label>
                            <input id="direksi-nama" name="direksi[nama]" type="text" required value="{{ old('direksi.nama', $direksi['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-1.5">
                    <label for="direksi-kutipan" class="font-body text-label-lg text-light-on-surface">Kutipan Sambutan Direktur</label>
                    <textarea id="direksi-kutipan" name="direksi[kutipan]" rows="4" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('direksi.kutipan', $direksi['kutipan']) }}</textarea>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <span class="font-body text-label-lg text-light-on-surface">Daftar Bidang ({{ count($direksi['bidang']) }} Bidang)</span>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($direksi['bidang'] as $index => $bidang)
                        <div class="p-3.5 rounded border border-light-outline-variant bg-light-surface-container-low/40 flex flex-col gap-2.5">
                            <div class="flex flex-col gap-1">
                                <label for="bidang-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Nama Bidang {{ $index + 1 }}</label>
                                <input id="bidang-{{ $index + 1 }}" name="direksi[bidang][{{ $index }}][nama]" type="text" required value="{{ old("direksi.bidang.{$index}.nama", $bidang['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="bidang-{{ $index + 1 }}-desc" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Bidang</label>
                                <textarea id="bidang-{{ $index + 1 }}-desc" name="direksi[bidang][{{ $index }}][deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old("direksi.bidang.{$index}.deskripsi", $bidang['deskripsi']) }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. Unit Produksi & Wilayah Layanan -->
        <section data-editor-section="unit produksi wilayah layanan waduk cabang" class="lg:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">4. Unit Produksi &amp; Wilayah Layanan</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="infrastruktur-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                    <input id="infrastruktur-section-badge" name="infrastruktur[section_badge]" type="text" required value="{{ old('infrastruktur.section_badge', $infrastruktur['section_badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="infrastruktur-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian</label>
                    <input id="infrastruktur-section-judul" name="infrastruktur[section_judul]" type="text" required value="{{ old('infrastruktur.section_judul', $infrastruktur['section_judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="wilayah-layanan" class="font-body text-label-sm text-light-on-surface-variant">Cakupan Wilayah Layanan</label>
                    <input id="wilayah-layanan" name="infrastruktur[wilayah_layanan]" type="text" required value="{{ old('infrastruktur.wilayah_layanan', $infrastruktur['wilayah_layanan']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($infrastruktur['units'] as $index => $unit)
                    <div class="p-3.5 rounded border border-light-outline-variant bg-light-surface-container-low/40 flex flex-col gap-2.5">
                        <div class="flex flex-col gap-1">
                            <label for="unit-{{ $index + 1 }}-kat" class="font-body text-label-sm text-light-on-surface-variant">Kategori Unit {{ $index + 1 }}</label>
                            <input id="unit-{{ $index + 1 }}-kat" name="infrastruktur[units][{{ $index }}][kategori]" type="text" required value="{{ old("infrastruktur.units.{$index}.kategori", $unit['kategori']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-label-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="unit-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Nama Unit</label>
                            <input id="unit-{{ $index + 1 }}" name="infrastruktur[units][{{ $index }}][nama]" type="text" required value="{{ old("infrastruktur.units.{$index}.nama", $unit['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="unit-{{ $index + 1 }}-desc" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Unit</label>
                            <textarea id="unit-{{ $index + 1 }}-desc" name="infrastruktur[units][{{ $index }}][deskripsi]" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old("infrastruktur.units.{$index}.deskripsi", $unit['deskripsi']) }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Bottom Action Bar -->
        <div class="lg:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">info</span>
                <span id="save-status-msg" class="font-body text-body-md">
                    {{ session('status', 'Perubahan langsung diperbarui ke halaman Profil situs publik.') }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="action" value="draft" id="save-draft-btn" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus:outline-none focus:ring-2 focus:ring-light-primary/20 transition-colors">
                    Simpan Draf
                </button>
                <button type="submit" name="action" value="publish" class="inline-flex items-center gap-2 px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan &amp; Terbitkan Profil</span>
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
