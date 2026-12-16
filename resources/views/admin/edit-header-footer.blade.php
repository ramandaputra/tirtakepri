@php
    $header = $content['header'];
    $navbar = $content['navbar'];
    $footer = $content['footer'];
    $sosial = $content['sosial'];
    $pasangBaruModal = $content['pasang_baru_modal'];
@endphp

<x-layouts.admin
    title="Edit Header & Footer — Control Panel CMS Tirta Kepri"
    active-nav="header-footer"
    :record-status="$recordStatus"
    status-label="Global 5 Halaman"
    status-icon="sync"
    search-placeholder="Cari pengaturan logo, menu navbar, atau footer..."
    search-aria-label="Cari pengaturan header dan footer"
    page-title="Edit Header & Footer Global"
    page-description="Perubahan pada identitas header, susunan menu navbar, dan footer 4 kolom diterapkan serentak ke seluruh halaman situs."
    :preview-url="route('home')"
    preview-label="Pratinjau Situs"
>
    <form id="edit-header-footer-form" method="POST" action="{{ route('admin.header-footer.update') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <!-- Row 1: Header & Navbar -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 1. Top Bar & Identitas Header -->
            <section data-editor-section="top bar identitas header logo nama instansi subjudul brand call center jam layanan tombol aksi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">1. Top Bar &amp; Identitas Header</h2>

                <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                    <div class="flex flex-col gap-2 shrink-0 items-start">
                        <div class="bg-light-surface-container-low border border-light-outline-variant rounded p-2">
                            <img data-image-preview="logo-image-input" src="{{ $header['logo'] }}" alt="Logo Header Tirta Kepri" class="h-12 w-auto object-contain">
                        </div>
                        <input id="logo-image-input" name="logo_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                        <label for="logo-image-input" class="cursor-pointer inline-flex items-center gap-1 px-2.5 py-1 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-sm hover:bg-light-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">upload</span>
                            <span>Ganti Logo</span>
                        </label>
                    </div>

                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex flex-col gap-1">
                            <label for="header-nama-instansi" class="font-body text-label-sm text-light-on-surface-variant">Nama Instansi</label>
                            <input id="header-nama-instansi" name="header[nama_instansi]" type="text" required value="{{ old('header.nama_instansi', $header['nama_instansi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="header-subjudul-brand" class="font-body text-label-sm text-light-on-surface-variant">Subjudul Brand</label>
                            <input id="header-subjudul-brand" name="header[subjudul_brand]" type="text" required value="{{ old('header.subjudul_brand', $header['subjudul_brand']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="header-topbar-kiri" class="font-body text-label-sm text-light-on-surface-variant">Top Bar Kiri (Call Center)</label>
                    <input id="header-topbar-kiri" name="header[top_bar_kiri]" type="text" required value="{{ old('header.top_bar_kiri', $header['top_bar_kiri']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="header-topbar-kanan" class="font-body text-label-sm text-light-on-surface-variant">Top Bar Kanan (Jam Layanan)</label>
                    <input id="header-topbar-kanan" name="header[top_bar_kanan]" type="text" required value="{{ old('header.top_bar_kanan', $header['top_bar_kanan']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="header-cta-label" class="font-body text-label-sm text-light-on-surface-variant">Tombol Aksi Utama Header</label>
                        <input id="header-cta-label" name="header[cta_label]" type="text" required value="{{ old('header.cta_label', $header['cta_label']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="header-cta-url" class="font-body text-label-sm text-light-on-surface-variant">Tautan Tombol Aksi Utama</label>
                        <input id="header-cta-url" name="header[cta_url]" type="text" required value="{{ old('header.cta_url', $header['cta_url'] ?? 'https://tirtakepri.co.id/tarif/') }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>
            </section>

            <!-- 2. Susunan Menu Navbar Utama -->
            <section data-editor-section="susunan menu navbar 5 tab beranda profil info pelanggan berita kontak" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">2. Susunan Menu Navbar (5 Tab)</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Atur label menu yang tampil pada bilah navigasi utama di seluruh halaman.</p>

                <div class="flex flex-col gap-3">
                    @foreach ($navbar as $index => $navItem)
                        @php
                            $isVisible = old("navbar.{$index}") !== null
                                ? (bool) old("navbar.{$index}.visible")
                                : (bool) $navItem['visible'];
                        @endphp
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded bg-light-surface-container-low font-mono text-label-sm text-light-primary flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                            <input name="navbar[{{ $index }}][label]" type="text" aria-label="Menu {{ $index + 1 }}" required value="{{ old("navbar.{$index}.label", $navItem['label']) }}" class="flex-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <label class="inline-flex items-center gap-1.5 shrink-0 cursor-pointer">
                                <input name="navbar[{{ $index }}][visible]" type="checkbox" value="1" @checked($isVisible) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                                <span class="font-body text-label-sm text-light-on-surface-variant">Tampil</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Row 2: Footer Korporat 4 Kolom -->
        <section data-editor-section="footer korporat 4 kolom profil singkat kantor pusat alamat telepon peta navigasi layanan hak cipta" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-5">
            <h2 class="font-headline text-headline-sm text-light-on-surface">3. Footer Korporat (4 Kolom)</h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Kolom 1: Tentang -->
                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-primary">Kolom 1 — Profil Singkat</span>
                    <div class="flex flex-col gap-1">
                        <label for="footer-deskripsi" class="font-body text-label-sm text-light-on-surface-variant">Deskripsi di Bawah Logo Footer</label>
                        <textarea id="footer-deskripsi" name="footer[deskripsi]" rows="4" aria-label="Deskripsi Footer" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('footer.deskripsi', $footer['deskripsi']) }}</textarea>
                    </div>
                </div>

                <!-- Kolom 4: Kantor Pusat -->
                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-primary">Kolom 4 — Kantor Pusat &amp; Tautan</span>
                    <div class="flex flex-col gap-1">
                        <label for="footer-kantor-alamat" class="font-body text-label-sm text-light-on-surface-variant">Alamat Kantor Pusat</label>
                        <input id="footer-kantor-alamat" name="footer[kantor][alamat]" type="text" aria-label="Alamat Footer" required value="{{ old('footer.kantor.alamat', $footer['kantor']['alamat']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex flex-col gap-1">
                            <label for="footer-kantor-telepon" class="font-body text-label-sm text-light-on-surface-variant">Telepon (Tautan Panggil)</label>
                            <input id="footer-kantor-telepon" name="footer[kantor][telepon]" type="text" aria-label="Telepon Footer" required value="{{ old('footer.kantor.telepon', $footer['kantor']['telepon']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="footer-kantor-peta" class="font-body text-label-sm text-light-on-surface-variant">Tautan Peta Lokasi</label>
                            <input id="footer-kantor-peta" name="footer[kantor][peta_url]" type="url" aria-label="Tautan Peta Lokasi" required value="{{ old('footer.kantor.peta_url', $footer['kantor']['peta_url']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi (Label + Tautan) -->
                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-primary">Kolom 2 — Navigasi (Label &amp; Tautan)</span>
                    <div class="flex flex-col gap-2">
                        @foreach ($footer['navigasi'] as $index => $link)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <input name="footer[navigasi][{{ $index }}][label]" type="text" aria-label="Label Navigasi {{ $index + 1 }}" required value="{{ old("footer.navigasi.{$index}.label", $link['label']) }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                <input name="footer[navigasi][{{ $index }}][tautan]" type="text" aria-label="Tautan Navigasi {{ $index + 1 }}" required value="{{ old("footer.navigasi.{$index}.tautan", $link['tautan']) }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-label-sm text-light-primary focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kolom 3: Layanan Pelanggan (Label + Tautan) -->
                <div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
                    <span class="font-headline text-label-lg text-light-primary">Kolom 3 — Layanan (Label &amp; Tautan)</span>
                    <div class="flex flex-col gap-2">
                        @foreach ($footer['layanan'] as $index => $link)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <input name="footer[layanan][{{ $index }}][label]" type="text" aria-label="Label Layanan {{ $index + 1 }}" required value="{{ old("footer.layanan.{$index}.label", $link['label']) }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                <input name="footer[layanan][{{ $index }}][tautan]" type="text" aria-label="Tautan Layanan {{ $index + 1 }}" required value="{{ old("footer.layanan.{$index}.tautan", $link['tautan']) }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-label-sm text-light-primary focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="footer-hak-cipta" class="font-body text-label-sm text-light-on-surface-variant">Teks Hak Cipta (Bottom Bar Footer)</label>
                    <input id="footer-hak-cipta" name="footer[hak_cipta]" type="text" required value="{{ old('footer.hak_cipta', $footer['hak_cipta']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
                <div class="flex flex-col gap-1">
                    <label for="footer-tagline" class="font-body text-label-sm text-light-on-surface-variant">Tagline Budaya Kerja (Kanan Bawah)</label>
                    <input id="footer-tagline" name="footer[tagline]" type="text" required value="{{ old('footer.tagline', $footer['tagline']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>
        </section>

        <!-- Row 3: Tautan Media Sosial & Pop-up Pasang Baru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <section data-editor-section="media sosial resmi instagram facebook twitter x footer kontak" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">4. Tautan Media Sosial Resmi</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Digunakan pada footer situs dan halaman Kontak.</p>

                <div class="flex flex-col gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="sosial-instagram" class="font-body text-label-sm text-light-on-surface-variant">URL Instagram</label>
                        <input id="sosial-instagram" name="sosial[instagram]" type="url" required value="{{ old('sosial.instagram', $sosial['instagram']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="sosial-facebook" class="font-body text-label-sm text-light-on-surface-variant">URL Facebook</label>
                        <input id="sosial-facebook" name="sosial[facebook]" type="url" required value="{{ old('sosial.facebook', $sosial['facebook']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="sosial-twitter" class="font-body text-label-sm text-light-on-surface-variant">URL X / Twitter</label>
                        <input id="sosial-twitter" name="sosial[twitter]" type="url" required value="{{ old('sosial.twitter', $sosial['twitter']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>
            </section>

            <section data-editor-section="popup pop up pemberitahuan pendaftaran pasang baru sambungan" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">5. Pop-up Pemberitahuan Pasang Baru</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Teks dialog saat pengunjung menekan tombol Ajukan Pasang Baru di Beranda atau Info Pelanggan.</p>

                <div class="flex flex-col gap-3">
                    <div class="flex flex-col gap-1">
                        <label for="pasang-modal-judul" class="font-body text-label-sm text-light-on-surface-variant">Judul Dialog</label>
                        <input id="pasang-modal-judul" name="pasang_baru_modal[judul]" type="text" required value="{{ old('pasang_baru_modal.judul', $pasangBaruModal['judul']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="pasang-modal-pesan" class="font-body text-label-sm text-light-on-surface-variant">Isi Pemberitahuan</label>
                        <textarea id="pasang-modal-pesan" name="pasang_baru_modal[pesan]" rows="4" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('pasang_baru_modal.pesan', $pasangBaruModal['pesan']) }}</textarea>
                    </div>
                </div>
            </section>
        </div>

        <!-- Bottom Save Action Bar -->
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">info</span>
                <span id="save-status-msg" class="font-body text-body-md">
                    {{ session('status', 'Pengaturan Header & Footer global langsung diterapkan ke seluruh halaman situs.') }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="action" value="draft" id="save-draft-btn" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low focus:outline-none focus:ring-2 focus:ring-light-primary/20 transition-colors">
                    Simpan Draf
                </button>
                <button type="submit" name="action" value="publish" class="inline-flex items-center gap-2 px-5 py-2 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan Header &amp; Footer</span>
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
