@php
    $cekTagihan = $content['cek_tagihan'];
    $kanalPembayaran = $content['kanal_pembayaran'];
    $tarif = $content['tarif'];
    $jadwalPengaliran = $content['jadwal_pengaliran'];
    $pasangBaru = $content['pasang_baru'];
@endphp

<x-layouts.admin
    title="Edit Info Pelanggan — Control Panel CMS Tirta Kepri"
    active-nav="info-pelanggan"
    :record-status="$recordStatus"
    search-placeholder="Cari bagian tarif, jadwal, atau pasang baru..."
    search-aria-label="Cari bagian editor info pelanggan"
    page-title="Edit Halaman Info Pelanggan"
    page-description="Kelola pengaturan cek tagihan, kanal pembayaran resmi, tarif progresif golongan S1–I1, jadwal pengaliran, dan alur pasang baru."
    :preview-url="route('info-pelanggan')"
    preview-label="Pratinjau Info Pelanggan"
>
    <form id="edit-info-pelanggan-form" method="POST" action="{{ route('admin.info-pelanggan.update') }}" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <!-- Row 1: Cek Tagihan & Kanal Pembayaran -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 1. Pengaturan Cek Tagihan -->
            <section data-editor-section="cek tagihan periode batas bayar denda nomor sambungan" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">1. Pengaturan Cek Tagihan Air</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="cek-periode" class="font-body text-label-sm text-light-on-surface-variant">Periode Tagihan Aktif</label>
                        <input id="cek-periode" name="cek_tagihan[periode]" type="text" required value="{{ old('cek_tagihan.periode', $cekTagihan['periode']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="cek-batas-bayar" class="font-body text-label-sm text-light-on-surface-variant">Batas Bayar Bebas Denda</label>
                        <input id="cek-batas-bayar" name="cek_tagihan[batas_bayar]" type="text" required value="{{ old('cek_tagihan.batas_bayar', $cekTagihan['batas_bayar']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="cek-contoh-id" class="font-body text-label-sm text-light-on-surface-variant">Contoh Format Nomor Sambungan</label>
                    <input id="cek-contoh-id" name="cek_tagihan[contoh_id]" type="text" required value="{{ old('cek_tagihan.contoh_id', $cekTagihan['contoh_id']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </section>

            <!-- 2. Kanal Pembayaran Resmi -->
            <section data-editor-section="kanal pembayaran resmi perbankan qris dompet digital loket ritel" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">2. Kanal Pembayaran Resmi</h2>

                @foreach ($kanalPembayaran as $index => $kanal)
                    <div class="flex flex-col gap-1">
                        <label for="kanal-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Kanal {{ $index + 1 }} — {{ $kanal['title'] }}</label>
                        <input id="kanal-{{ $index + 1 }}" name="kanal_pembayaran[{{ $index }}]" type="text" required value="{{ old("kanal_pembayaran.{$index}", $kanal['detail']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                @endforeach
            </section>
        </div>

        <!-- Row 2: Tabel Tarif Progresif per Golongan -->
        <section data-editor-section="tarif air minum golongan progresif s1 r1 r2 n1 i1 kubikasi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">3. Tarif Air Minum per Golongan (Rp / m³)</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Sesuai struktur tarif progresif Peraturan Gubernur Kepulauan Riau.</p>
                </div>
            </div>

            <div class="overflow-x-auto border border-light-outline-variant rounded">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface">Golongan</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface">Kategori Pelanggan</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface">0 – 10 m³</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface">11 – 20 m³</th>
                            <th class="px-4 py-3 font-body text-label-lg text-light-on-surface">&gt; 20 m³</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($tarif as $index => $row)
                            <tr>
                                <td class="px-4 py-3 font-mono text-mono-md text-light-primary">{{ $row['kode'] }}</td>
                                <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $row['kategori'] }}</td>
                                <td class="px-4 py-3">
                                    <input type="text" name="tarif[{{ $index }}][tier_1]" aria-label="Tarif {{ $row['kode'] }} 0-10 m3" required value="{{ old("tarif.{$index}.tier_1", $row['tier_1']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="tarif[{{ $index }}][tier_2]" aria-label="Tarif {{ $row['kode'] }} 11-20 m3" required value="{{ old("tarif.{$index}.tier_2", $row['tier_2']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="tarif[{{ $index }}][tier_3]" aria-label="Tarif {{ $row['kode'] }} &gt;20 m3" required value="{{ old("tarif.{$index}.tier_3", $row['tier_3']) }}" class="w-28 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Row 3: Jadwal Pengaliran & Alur Pasang Baru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 4. Jadwal Pengaliran & Pemeliharaan -->
            <section data-editor-section="jadwal pengaliran pemeliharaan tanjungpinang timur bukit bestari bintan kijang" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">4. Jadwal Pengaliran &amp; Pemeliharaan</h2>

                <div class="flex flex-col gap-3">
                    @foreach ($jadwalPengaliran as $index => $item)
                        @php
                            $currentStatus = old("jadwal_pengaliran.{$index}.status", $item['status']);
                        @endphp
                        <div class="p-3.5 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-headline text-label-lg text-light-on-surface">{{ $item['wilayah'] }}</span>
                                <select name="jadwal_pengaliran[{{ $index }}][status]" aria-label="Status {{ $item['wilayah'] }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest pl-3 pr-8 py-1 font-body text-label-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                    <option value="Pemeliharaan" @selected($currentStatus === 'Pemeliharaan')>Pemeliharaan</option>
                                    <option value="Normal" @selected($currentStatus === 'Normal')>Normal</option>
                                    <option value="Bergilir" @selected($currentStatus === 'Bergilir')>Bergilir</option>
                                </select>
                            </div>
                            <input type="text" name="jadwal_pengaliran[{{ $index }}][keterangan]" aria-label="Keterangan {{ $item['wilayah'] }}" required value="{{ old("jadwal_pengaliran.{$index}.keterangan", $item['keterangan']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 5. Alur Pendaftaran Pasang Baru -->
            <section data-editor-section="alur pendaftaran pasang baru berkas survei pembayaran instalasi meteran" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                <h2 class="font-headline text-headline-sm text-light-on-surface">5. Alur Pendaftaran Pasang Baru (4 Tahap)</h2>

                @foreach ($pasangBaru as $index => $step)
                    <div class="flex flex-col gap-1">
                        <label for="pasang-baru-{{ $index + 1 }}" class="font-body text-label-sm text-light-on-surface-variant">Tahap {{ $index + 1 }} — {{ $step['judul'] }}</label>
                        <input id="pasang-baru-{{ $index + 1 }}" name="pasang_baru[{{ $index }}]" type="text" required value="{{ old("pasang_baru.{$index}", $step['deskripsi']) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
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
