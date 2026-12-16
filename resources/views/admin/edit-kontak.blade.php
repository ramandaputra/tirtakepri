@php
    $banner = $content['banner'];
    $saluran = $content['saluran'];
    $kantorPusat = $content['kantor_pusat'];
    $formulir = $content['formulir'];
    $cabangSection = $content['cabang_section'];
    $cabang = $content['cabang'];
@endphp

<x-layouts.admin
    title="Edit Kontak — Control Panel CMS Tirta Kepri"
    active-nav="kontak"
    :record-status="$recordStatus"
    search-placeholder="Cari banner, saluran kontak, jam layanan, atau cabang..."
    search-aria-label="Cari bagian editor kontak"
    page-title="Edit Halaman Kontak"
    page-description="Perbarui banner halaman, saluran kontak cepat, formulir pengaduan daring, jam operasional kantor pusat, dan kantor cabang."
    :preview-url="route('kontak')"
    preview-label="Pratinjau Kontak"
>
    <form id="edit-kontak-form" method="POST" action="{{ route('admin.kontak.update') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <!-- Banner Halaman Kontak -->
        <section data-editor-section="banner header kontak breadcrumb deskripsi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Banner Halaman Kontak</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="kontak-banner-breadcrumb" class="font-body text-label-sm text-light-on-surface-variant">Teks Breadcrumb</label>
                    <input id="kontak-banner-breadcrumb" name="banner[breadcrumb]" type="text" required value="{{ old('banner.breadcrumb', $banner['breadcrumb']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="kontak-banner-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Utama Banner</label>
                    <input id="kontak-banner-judul" name="banner[judul]" type="text" required value="{{ old('banner.judul', $banner['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="md:col-span-3 flex flex-col gap-1.5">
                    <label for="kontak-banner-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi Singkat Banner</label>
                    <textarea id="kontak-banner-deskripsi" name="banner[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('banner.deskripsi', $banner['deskripsi']) }}</textarea>
                </div>
            </div>
        </section>

        <!-- Section 1: 3 Saluran Kontak Cepat -->
        <section data-editor-section="saluran kontak cepat call center whatsapp pengaduan email resmi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-sm text-light-on-surface">1. Saluran Kontak Cepat</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-primary">Call Center 24 Jam</span>
                    <div class="flex flex-col gap-1">
                        <label for="saluran-call-center" class="font-body text-label-sm text-light-on-surface-variant">Nomor Telepon</label>
                        <input id="saluran-call-center" name="saluran[call_center][value]" type="text" required value="{{ old('saluran.call_center.value', $saluran['call_center']['value']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="saluran-call-center-desc" class="font-body text-label-sm text-light-on-surface-variant">Keterangan Singkat</label>
                        <textarea id="saluran-call-center-desc" name="saluran[call_center][keterangan]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('saluran.call_center.keterangan', $saluran['call_center']['keterangan']) }}</textarea>
                    </div>
                </div>

                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-secondary">WhatsApp Pengaduan</span>
                    <div class="flex flex-col gap-1">
                        <label for="saluran-whatsapp" class="font-body text-label-sm text-light-on-surface-variant">Nomor WhatsApp</label>
                        <input id="saluran-whatsapp" name="saluran[whatsapp][value]" type="text" required value="{{ old('saluran.whatsapp.value', $saluran['whatsapp']['value']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="saluran-whatsapp-desc" class="font-body text-label-sm text-light-on-surface-variant">Keterangan Singkat</label>
                        <textarea id="saluran-whatsapp-desc" name="saluran[whatsapp][keterangan]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('saluran.whatsapp.keterangan', $saluran['whatsapp']['keterangan']) }}</textarea>
                    </div>
                </div>

                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-primary">Email Resmi</span>
                    <div class="flex flex-col gap-1">
                        <label for="saluran-email" class="font-body text-label-sm text-light-on-surface-variant">Alamat Email</label>
                        <input id="saluran-email" name="saluran[email][value]" type="email" required value="{{ old('saluran.email.value', $saluran['email']['value']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="saluran-email-desc" class="font-body text-label-sm text-light-on-surface-variant">Keterangan Singkat</label>
                        <textarea id="saluran-email-desc" name="saluran[email][keterangan]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('saluran.email.keterangan', $saluran['email']['keterangan']) }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2 & 3: Kantor Pusat & Formulir Pengaduan -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 2. Kantor Pusat & Jam Layanan -->
            <section data-editor-section="kantor pusat jam layanan senin kamis jumat reaksi cepat alamat" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">2. Kantor Pusat &amp; Jam Layanan</h2>

                <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                    <div class="flex flex-col gap-2 shrink-0">
                        <img data-image-preview="kantor-image-input" src="{{ $kantorPusat['image'] }}" alt="Kantor Pusat Tirta Kepri" class="w-28 h-20 rounded-md object-cover border border-light-outline-variant">
                        <input id="kantor-image-input" name="kantor_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                        <label for="kantor-image-input" class="cursor-pointer inline-flex items-center justify-center gap-1 px-2.5 py-1 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">upload</span>
                            <span>Ganti Foto</span>
                        </label>
                    </div>

                    <div class="flex-1 flex flex-col gap-1">
                        <label for="kantor-alamat" class="font-body text-label-sm text-light-on-surface-variant">Alamat Kantor Pusat</label>
                        <input id="kantor-alamat" name="kantor_pusat[alamat]" type="text" required value="{{ old('kantor_pusat.alamat', $kantorPusat['alamat']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="jam-senin-kamis" class="font-body text-label-sm text-light-on-surface-variant">Senin – Kamis</label>
                        <input id="jam-senin-kamis" name="kantor_pusat[senin_kamis]" type="text" required value="{{ old('kantor_pusat.senin_kamis', $kantorPusat['senin_kamis']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="jam-jumat" class="font-body text-label-sm text-light-on-surface-variant">Jumat</label>
                        <input id="jam-jumat" name="kantor_pusat[jumat]" type="text" required value="{{ old('kantor_pusat.jumat', $kantorPusat['jumat']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="jam-urc" class="font-body text-label-sm text-light-on-surface-variant">Unit Reaksi Cepat</label>
                        <input id="jam-urc" name="kantor_pusat[urc]" type="text" required value="{{ old('kantor_pusat.urc', $kantorPusat['urc']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>
            </section>

            <!-- 3. Pengaturan Formulir Pengaduan Daring -->
            <section data-editor-section="formulir pengaduan daring kategori keperluan pesan konfirmasi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">3. Formulir Pengaduan Daring</h2>

                <div class="flex flex-col gap-1">
                    <label for="formulir-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Formulir</label>
                    <input id="formulir-judul" name="formulir[judul]" type="text" required value="{{ old('formulir.judul', $formulir['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="formulir-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Pengantar Formulir</label>
                    <textarea id="formulir-deskripsi" name="formulir[deskripsi]" rows="2" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('formulir.deskripsi', $formulir['deskripsi']) }}</textarea>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="formulir-kategori" class="font-body text-label-sm text-light-on-surface-variant">Daftar Kategori Keperluan (pisahkan dengan tanda |)</label>
                    <input id="formulir-kategori" name="formulir[kategori]" type="text" required value="{{ old('formulir.kategori', $formulir['kategori']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="formulir-konfirmasi" class="font-body text-label-sm text-light-on-surface-variant">Pesan Konfirmasi Setelah Kirim</label>
                    <input id="formulir-konfirmasi" name="formulir[pesan_konfirmasi]" type="text" required value="{{ old('formulir.pesan_konfirmasi', $formulir['pesan_konfirmasi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </section>
        </div>

        <!-- Section 4: Kantor Cabang & Loket Resmi -->
        <section data-editor-section="kantor cabang loket resmi tanjungpinang kijang bintan timur tanjung uban utara" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-headline-sm text-light-on-surface">4. Kantor Cabang &amp; Loket Resmi</h2>
                <a href="{{ route('admin.header-footer.edit') }}" class="font-body text-label-sm text-light-primary hover:underline">Kelola Tautan Media Sosial</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="cabang-section-badge" class="font-body text-label-sm text-light-on-surface-variant">Label Atas Bagian</label>
                    <input id="cabang-section-badge" name="cabang_section[badge]" type="text" required value="{{ old('cabang_section.badge', $cabangSection['badge']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="cabang-section-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Bagian Cabang</label>
                    <input id="cabang-section-judul" name="cabang_section[judul]" type="text" required value="{{ old('cabang_section.judul', $cabangSection['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($cabang as $index => $item)
                    <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                        <div class="flex flex-col gap-1">
                            <label for="cabang-{{ $index }}-wilayah" class="font-body text-label-sm {{ $item['color'] }}">Wilayah Cabang {{ $index + 1 }}</label>
                            <input id="cabang-{{ $index }}-wilayah" name="cabang[{{ $index }}][wilayah]" type="text" required value="{{ old("cabang.{$index}.wilayah", $item['wilayah']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-label-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="cabang-{{ $index }}-nama" class="font-body text-label-sm text-light-on-surface-variant">Nama Kantor / Loket</label>
                            <input id="cabang-{{ $index }}-nama" name="cabang[{{ $index }}][nama]" type="text" required value="{{ old("cabang.{$index}.nama", $item['nama']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="cabang-{{ $index }}-alamat" class="font-body text-label-sm text-light-on-surface-variant">Alamat Lengkap</label>
                            <input id="cabang-{{ $index }}-alamat" name="cabang[{{ $index }}][alamat]" type="text" required value="{{ old("cabang.{$index}.alamat", $item['alamat']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="cabang-{{ $index }}-maps" class="font-body text-label-sm text-light-on-surface-variant">Tautan Google Maps</label>
                            <input id="cabang-{{ $index }}-maps" name="cabang[{{ $index }}][maps_url]" type="url" required value="{{ old("cabang.{$index}.maps_url", $item['maps_url'] ?? '') }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-label-sm text-light-primary focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Bottom Save Action Bar -->
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">info</span>
                <span id="save-status-msg" class="font-body text-body-md">
                    {{ session('status', 'Perubahan langsung diperbarui ke halaman Kontak situs publik.') }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="action" value="draft" id="save-draft-btn" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus:outline-none focus:ring-2 focus:ring-light-primary/20 transition-colors">
                    Simpan Draf
                </button>
                <button type="submit" name="action" value="publish" class="inline-flex items-center gap-2 px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan &amp; Terbitkan Kontak</span>
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
