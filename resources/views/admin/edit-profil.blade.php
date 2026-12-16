@php
    $identitas = $content['identitas'];
    $visiMisi = $content['visi_misi'];
    $direksi = $content['direksi'];
    $infrastruktur = $content['infrastruktur'];
    $unitLabels = [
        'Unit 1 (Waduk & IPA)',
        'Unit 2 (Waduk & IPA)',
        'Cabang 1',
        'Cabang 2',
    ];
@endphp

<x-layouts.admin
    title="Edit Profil — Control Panel CMS Tirta Kepri"
    active-nav="profil"
    :record-status="$recordStatus"
    search-placeholder="Cari bagian sejarah, visi misi, direksi, atau unit..."
    search-aria-label="Cari bagian editor profil"
    page-title="Edit Halaman Profil"
    page-description="Sunting seluruh bagian halaman Profil: Sejarah & Identitas, Visi & Misi, Direktur Utama, dan Unit Produksi."
    :preview-url="route('profil')"
    preview-label="Pratinjau Profil"
>
    <form id="edit-profil-form" method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @csrf
        @method('PUT')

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

                <div class="flex-1 flex flex-col gap-1.5">
                    <label for="identitas-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Tentang Kami</label>
                    <input id="identitas-judul" name="identitas[judul]" type="text" required value="{{ old('identitas.judul', $identitas['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="identitas-deskripsi" class="font-body text-label-lg text-light-on-surface">Deskripsi Tentang Kami</label>
                <textarea id="identitas-deskripsi" name="identitas[deskripsi]" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('identitas.deskripsi', $identitas['deskripsi']) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="flex flex-col gap-1">
                    <label for="identitas-tahun" class="font-body text-label-sm text-light-on-surface-variant">Tahun Berdiri</label>
                    <input id="identitas-tahun" name="identitas[tahun_berdiri]" type="text" required value="{{ old('identitas.tahun_berdiri', $identitas['tahun_berdiri']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="identitas-pelanggan" class="font-body text-label-sm text-light-on-surface-variant">Pelanggan Aktif</label>
                    <input id="identitas-pelanggan" name="identitas[pelanggan_aktif]" type="text" required value="{{ old('identitas.pelanggan_aktif', $identitas['pelanggan_aktif']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="identitas-produksi" class="font-body text-label-sm text-light-on-surface-variant">Wilayah Layanan</label>
                    <input id="identitas-produksi" name="identitas[kapasitas_produksi]" type="text" required value="{{ old('identitas.kapasitas_produksi', $identitas['kapasitas_produksi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>
        </section>

        <!-- 2. Visi & Misi Perusahaan -->
        <section data-editor-section="visi misi perusahaan poin standar" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">2. Visi &amp; Misi Perusahaan</h2>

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
        <section data-editor-section="direktur utama sambutan bidang operasional" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">3. Direktur Utama &amp; Bidang</h2>

            <div class="flex flex-col sm:flex-row sm:items-start gap-4">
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

            <div class="flex flex-col gap-1.5">
                <label for="direksi-kutipan" class="font-body text-label-lg text-light-on-surface">Kutipan Sambutan Direktur</label>
                <textarea id="direksi-kutipan" name="direksi[kutipan]" rows="4" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('direksi.kutipan', $direksi['kutipan']) }}</textarea>
            </div>

            <div class="flex flex-col gap-2">
                <span class="font-body text-label-sm text-light-on-surface-variant">Daftar Bidang (6 Bidang)</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($direksi['bidang'] as $index => $bidang)
                        <div class="flex flex-col gap-1">
                            <label for="bidang-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Bidang {{ $index + 1 }}</label>
                            <input id="bidang-{{ $index + 1 }}" name="direksi[bidang][{{ $index }}]" type="text" required value="{{ old("direksi.bidang.{$index}", $bidang['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. Unit Produksi & Wilayah Layanan -->
        <section data-editor-section="unit produksi wilayah layanan waduk cabang" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">4. Unit Produksi &amp; Wilayah Layanan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($infrastruktur['units'] as $index => $unit)
                    <div class="flex flex-col gap-1">
                        <label for="unit-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">{{ $unitLabels[$index] ?? 'Unit '.($index + 1) }}</label>
                        <input id="unit-{{ $index + 1 }}" name="infrastruktur[units][{{ $index }}]" type="text" required value="{{ old("infrastruktur.units.{$index}", $unit['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="wilayah-layanan" class="font-body text-label-sm text-light-on-surface-variant">Cakupan Wilayah Layanan</label>
                <input id="wilayah-layanan" name="infrastruktur[wilayah_layanan]" type="text" required value="{{ old('infrastruktur.wilayah_layanan', $infrastruktur['wilayah_layanan']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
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
