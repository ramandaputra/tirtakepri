@props([
    'periode' => 'Desember 2026',
    'contohId' => '090802891',
    'headingTag' => 'h2',
    'icon' => 'receipt_long',
    'landscape' => false,
])

<div class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 md:p-8 flex flex-col gap-5">
    <div class="flex items-center gap-3 pb-4 border-b border-light-outline-variant">
        <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $icon }}</span>
        </div>
        <div>
            <{{ $headingTag }} class="font-headline text-headline-sm text-light-on-surface">Cek Tagihan Air</{{ $headingTag }}>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Periode {{ $periode }} &middot; Sistem Pasca Bayar: dihitung dari pemakaian 1 bulan sebelumnya
            </p>
        </div>
    </div>

    <div class="{{ $landscape ? 'grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch' : 'flex-1 flex flex-col gap-4' }}">
        <div class="{{ $landscape ? 'lg:col-span-6 flex flex-col justify-between gap-4' : 'flex flex-col gap-4' }}">
            <div class="flex flex-col gap-3">
                <form id="bill-check-form" method="POST" action="{{ route('cek-tagihan.lookup') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                    @csrf
                    <label class="flex-1 flex flex-col gap-1.5">
                        <span class="font-body text-label-lg text-light-on-surface">Nomor Sambungan / ID Pelanggan</span>
                        <input id="customer-id-input" name="nosamb" type="text" maxlength="12" autocomplete="off" placeholder="Contoh: {{ $contohId }} (9 atau 5 digit)" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>
                    <button id="bill-check-submit" type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>Periksa Tagihan</span>
                    </button>
                </form>

                <div id="bill-feedback" hidden role="alert" class="rounded border border-light-error/40 bg-light-error-container text-light-on-error-container px-4 py-2.5 font-body text-body-md"></div>

                <div id="bill-matches-panel" hidden class="rounded bg-light-surface-container-low border border-light-outline-variant p-4 flex flex-col gap-2.5">
                    <p id="bill-matches-message" class="font-body text-label-lg text-light-on-surface"></p>
                    <div id="bill-matches-list" class="flex flex-col divide-y divide-light-outline-variant max-h-52 overflow-y-auto"></div>
                </div>
            </div>

            @if ($landscape)
                <p class="font-body text-label-sm text-light-on-surface-variant">
                    Masukkan 9 digit nomor sambungan atau 5 digit terakhir. Data terhubung ke <a href="https://pusimpel.com/cek_tagihan/" target="_blank" rel="noopener noreferrer" class="text-light-primary hover:underline">Pusimpel Tirta Kepri</a>.
                </p>
            @endif
        </div>

        <!-- Bill Result Panel (Privacy-first: Nama, Pemakaian Bulan Lalu, Total Tagihan) -->
        <div id="bill-result-panel" class="{{ $landscape ? 'lg:col-span-6 h-full' : 'flex-1' }} rounded bg-light-surface-container-low border border-light-outline-variant p-4 md:p-5 flex flex-col justify-between gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <span class="font-body text-label-sm text-light-on-surface-variant">Nama Pelanggan</span>
                    <p id="bill-customer-name" class="font-headline text-title-md text-light-on-surface truncate">Siap Memeriksa Tagihan</p>
                </div>
                <span id="bill-status-badge" class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface-variant text-light-on-surface-variant shrink-0">
                    <span class="font-body text-label-sm">Siap</span>
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-light-outline-variant">
                <div>
                    <span class="font-body text-label-sm text-light-on-surface-variant">Pemakaian Bulan Lalu</span>
                    <p id="bill-pemakaian" class="font-mono text-headline-sm text-light-on-surface tabular-nums">-</p>
                    <p id="bill-periode-label" class="font-body text-label-sm text-light-on-surface-variant mt-0.5"></p>
                </div>
                <div>
                    <span class="font-body text-label-sm text-light-on-surface-variant">Total Harga</span>
                    <p id="bill-total" class="font-mono text-headline-sm text-light-primary tabular-nums">-</p>
                    @unless ($landscape)
                        <p class="font-body text-label-sm text-light-on-surface-variant mt-0.5">
                            Sumber: <a href="https://pusimpel.com/cek_tagihan/" target="_blank" rel="noopener noreferrer" class="text-light-primary hover:underline">Pusimpel</a>
                        </p>
                    @endunless
                </div>
            </div>
        </div>
    </div>
</div>
