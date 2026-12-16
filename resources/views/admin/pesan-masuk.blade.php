@php
    $badgeStyles = [
        'Baru' => 'bg-light-primary-container text-light-on-primary-container',
        'Diproses' => 'bg-light-secondary-container text-light-on-secondary-container',
        'Selesai' => 'bg-light-surface-container-high text-light-on-surface',
    ];
    $unreadCount = $counts['Baru'];
    $selectedStatus = $selectedMessage?->status ?? 'Baru';
    $selectedBadgeClass = $badgeStyles[$selectedStatus] ?? $badgeStyles['Baru'];
    $selectedPhoneTel = $selectedMessage
        ? preg_replace('/[^0-9+]/', '', (string) $selectedMessage->phone)
        : '';
@endphp

<x-layouts.admin
    title="Pesan Masuk — Control Panel CMS Tirta Kepri"
    active-nav="pesan-masuk"
>
    <x-slot:toolbar>
        <!-- Top Admin Toolbar -->
        <header class="lg:sticky lg:top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 md:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 flex-1 max-w-md">
                <button id="sidebar-toggle-btn" type="button" aria-label="Tutup menu navigasi admin" aria-controls="admin-sidebar" aria-expanded="true" title="Buka/Tutup navigasi" class="hidden lg:inline-flex items-center justify-center p-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container transition-colors focus:outline-none focus:ring-2 focus:ring-light-primary/20 shrink-0">
                    <span id="sidebar-toggle-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">menu_open</span>
                </button>
                <div class="relative w-full">
                    <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input id="inbox-search-input" type="search" aria-label="Cari pesan masuk" placeholder="Cari nama pengirim, no. pelanggan, atau isi pesan..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-low pl-10 pr-3.5 py-1.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">mark_email_unread</span>
                    <span id="header-unread-text" class="font-body text-label-sm">{{ $unreadCount }} Pesan Baru</span>
                </span>

                <div class="flex items-center gap-2.5 pl-2 border-l border-light-outline-variant">
                    <div class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-label-sm">AH</div>
                    <div class="hidden md:flex flex-col">
                        <span class="font-body text-label-sm text-light-on-surface">{{ auth()->user()?->name ?? 'Admin Humas' }}</span>
                        <span class="font-body text-label-sm text-light-on-surface-variant">{{ auth()->user()?->username ?? 'tirtrskp' }}</span>
                    </div>
                </div>
            </div>
        </header>
    </x-slot:toolbar>

    <!-- Page Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-light-on-surface">Pesan Masuk Formulir Kontak</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Pantau, disposisikan, dan perbarui status tindak lanjut pesan pelanggan yang masuk dari halaman Kontak.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @if ($counts['all'] > 0)
                <form id="clear-pesan-masuk-form" method="POST" action="{{ route('admin.pesan-masuk.clear') }}" onsubmit="return confirm('Kosongkan seluruh pesan masuk? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded border border-light-error/40 bg-light-surface-container-lowest text-light-error font-body text-label-lg hover:bg-light-error-container/60 transition-colors">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete_sweep</span>
                        <span>Kosongkan Semua</span>
                    </button>
                </form>
            @endif
            <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                <span>Lihat Halaman Kontak</span>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-md border border-light-secondary/30 bg-light-secondary-container text-light-on-secondary-container px-4 py-3 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span class="font-body text-label-lg">{{ session('status') }}</span>
        </div>
    @endif

    <!-- Filter & Category Bar -->
    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-center justify-between gap-4">
        <div id="status-filter-tabs" class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status pesan">
            <button type="button" data-status-filter="all" class="px-3.5 py-1.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg transition-colors">Semua ({{ $counts['all'] }})</button>
            <button type="button" data-status-filter="Baru" class="px-3.5 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg transition-colors">Baru ({{ $counts['Baru'] }})</button>
            <button type="button" data-status-filter="Diproses" class="px-3.5 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg transition-colors">Diproses ({{ $counts['Diproses'] }})</button>
            <button type="button" data-status-filter="Selesai" class="px-3.5 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg transition-colors">Selesai ({{ $counts['Selesai'] }})</button>
        </div>

        <div class="flex items-center gap-2">
            <label for="category-filter" class="font-body text-label-sm text-light-on-surface-variant">Kategori:</label>
            <select id="category-filter" class="rounded border border-light-outline-variant bg-light-surface-container-lowest pl-3 pr-8 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                <option value="all">Semua Kategori</option>
                <option value="Pengaduan Gangguan / Kebocoran Pipa">Pengaduan Gangguan / Kebocoran Pipa</option>
                <option value="Pendaftaran Pasang Baru">Pendaftaran Pasang Baru</option>
                <option value="Informasi Tagihan & Koreksi Meter">Informasi Tagihan &amp; Koreksi Meter</option>
                <option value="Permohonan Informasi & Kerja Sama">Permohonan Informasi &amp; Kerja Sama</option>
                <option value="Informasi Tagihan & Tarif">Informasi Tagihan &amp; Tarif</option>
                <option value="Permintaan Uji Sampel Laboratorium">Permintaan Uji Sampel Laboratorium</option>
            </select>
        </div>
    </div>

    <!-- Master-Detail Inbox Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column: Message List -->
        <section aria-label="Daftar pesan masuk" class="lg:col-span-5 flex flex-col gap-3" id="message-list">
            @forelse ($messages as $item)
                @php
                    $isSelected = $selectedMessage && $selectedMessage->id === $item->id;
                    $itemBadgeClass = $badgeStyles[$item->status] ?? $badgeStyles['Baru'];
                    $formattedTime = $item->created_at?->format('d M Y, H:i') . ' WIB';
                    $shortTime = $item->created_at?->isToday()
                        ? $item->created_at->format('H:i').' WIB'
                        : $item->created_at?->format('d M');
                @endphp
                <button
                    type="button"
                    data-msg-id="{{ $item->reference_code }}"
                    data-update-url="{{ route('admin.pesan-masuk.update', $item) }}"
                    data-delete-url="{{ route('admin.pesan-masuk.destroy', $item) }}"
                    data-status="{{ $item->status }}"
                    data-category="{{ $item->category }}"
                    data-sender="{{ $item->sender_name }}"
                    data-customer-no="{{ $item->customer_number ?? '-' }}"
                    data-phone="{{ $item->phone }}"
                    data-time="{{ $formattedTime }}"
                    data-unit="{{ $item->assigned_unit }}"
                    data-notes="{{ $item->admin_notes ?? '' }}"
                    data-body="{{ $item->message }}"
                    class="msg-item text-left w-full p-4 rounded-md {{ $isSelected ? 'border-2 border-light-primary' : 'border border-light-outline-variant hover:border-light-primary/50' }} bg-light-surface-container-lowest flex flex-col gap-2 transition-colors focus:outline-none focus:ring-2 focus:ring-light-primary/20"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-headline text-title-md text-light-on-surface truncate">{{ $item->sender_name }}</span>
                        <span class="msg-badge px-2.5 py-0.5 rounded-full {{ $itemBadgeClass }} font-body text-label-sm shrink-0">{{ $item->status }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-light-on-surface-variant font-body text-label-sm">
                        <span class="truncate">{{ $item->category }}</span>
                        <span class="shrink-0">{{ $shortTime }}</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $item->message }}</p>
                    <span class="font-mono text-label-sm {{ $item->customer_number ? 'text-light-primary' : 'text-light-on-surface-variant' }}">
                        {{ $item->customer_number ? 'No. Pelanggan: '.$item->customer_number : 'Calon Pelanggan / Umum' }}
                    </span>
                </button>
            @empty
                <div class="p-6 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada pesan masuk dari formulir kontak.
                </div>
            @endforelse

            <div id="inbox-empty-state" hidden class="p-6 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-center font-body text-body-md text-light-on-surface-variant">
                Tidak ada pesan yang sesuai dengan pencarian atau filter.
            </div>
        </section>

        <!-- Right Column: Message Detail & Admin Processing -->
        <section aria-label="Detail dan proses pesan" class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-6">
            @if ($selectedMessage)
                <!-- Detail Header -->
                <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-light-outline-variant">
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2.5">
                            <span id="detail-msg-id" class="font-mono text-label-sm text-light-primary">{{ $selectedMessage->reference_code }}</span>
                            <span id="detail-status-badge" class="px-2.5 py-0.5 rounded-full {{ $selectedBadgeClass }} font-body text-label-sm">{{ $selectedMessage->status }}</span>
                        </div>
                        <h2 id="detail-sender" class="font-headline text-headline-sm text-light-on-surface">{{ $selectedMessage->sender_name }}</h2>
                        <span id="detail-time" class="font-body text-label-sm text-light-on-surface-variant">Dikirim pada {{ $selectedMessage->created_at?->format('d M Y, H:i') }} WIB</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a id="detail-wa-link" href="{{ $selectedPhoneTel !== '' ? 'tel:'.$selectedPhoneTel : '#process-message-form' }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">call</span>
                            <span>Hubungi Pengirim</span>
                        </a>
                        <form id="delete-message-form" method="POST" action="{{ route('admin.pesan-masuk.destroy', $selectedMessage) }}" onsubmit="return confirm('Hapus pesan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-light-error/40 bg-light-surface-container-lowest text-light-error font-body text-label-lg hover:bg-light-error-container/60 transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Sender Metadata Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-3 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                        <span class="font-body text-label-sm text-light-on-surface-variant">No. Pelanggan</span>
                        <span id="detail-customer-no" class="font-mono text-body-md text-light-on-surface">{{ $selectedMessage->customer_number ?? '-' }}</span>
                    </div>
                    <div class="p-3 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                        <span class="font-body text-label-sm text-light-on-surface-variant">Telepon / WhatsApp</span>
                        <span id="detail-phone" class="font-mono text-body-md text-light-on-surface">{{ $selectedMessage->phone }}</span>
                    </div>
                    <div class="p-3 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                        <span class="font-body text-label-sm text-light-on-surface-variant">Kategori Keperluan</span>
                        <span id="detail-category" class="font-body text-label-lg text-light-on-surface truncate">{{ $selectedMessage->category }}</span>
                    </div>
                </div>

                <!-- Message Body -->
                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-lg text-light-on-surface">Alamat Lengkap &amp; Detail Pesan</span>
                    <div class="p-4 rounded border border-light-outline-variant bg-light-surface-container-low/50">
                        <p id="detail-body" class="font-body text-body-md text-light-on-surface leading-relaxed">{{ $selectedMessage->message }}</p>
                    </div>
                </div>

                <!-- Admin Processing Form -->
                <form id="process-message-form" method="POST" action="{{ route('admin.pesan-masuk.update', $selectedMessage) }}" class="pt-4 border-t border-light-outline-variant flex flex-col gap-4">
                    @csrf
                    @method('PUT')

                    <h3 class="font-headline text-title-md text-light-on-surface">Tindak Lanjut &amp; Proses Admin</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="process-status" class="font-body text-label-lg text-light-on-surface">Status Penanganan</label>
                            <select id="process-status" name="status" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-3.5 pr-8 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                <option value="Baru" @selected($selectedStatus === 'Baru')>Baru (Belum Ditindaklanjuti)</option>
                                <option value="Diproses" @selected($selectedStatus === 'Diproses')>Diproses (Dalam Penanganan)</option>
                                <option value="Selesai" @selected($selectedStatus === 'Selesai')>Selesai (Sudah Ditangani)</option>
                            </select>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="process-unit" class="font-body text-label-lg text-light-on-surface">Disposisi Unit Terkait</label>
                            <select id="process-unit" name="assigned_unit" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-3.5 pr-8 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                @foreach (\App\Models\ContactMessage::UNITS as $unit)
                                    <option value="{{ $unit }}" @selected($selectedMessage->assigned_unit === $unit)>{{ $unit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="process-notes" class="font-body text-label-lg text-light-on-surface">Catatan Tindak Lanjut / Ringkasan Balasan</label>
                        <textarea id="process-notes" name="admin_notes" rows="3" placeholder="Tuliskan catatan disposisi petugas lapangan atau ringkasan balasan yang dikirimkan ke pelanggan..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('admin_notes', $selectedMessage->admin_notes) }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <span id="process-feedback" class="font-body text-body-md text-light-secondary" aria-live="polite">{{ session('status') }}</span>
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary/90 focus:outline-none focus:ring-2 focus:ring-light-primary/40 transition-colors">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">task_alt</span>
                            <span>Simpan Status &amp; Tindak Lanjut</span>
                        </button>
                    </div>
                </form>
            @else
                <div class="p-8 text-center font-body text-body-md text-light-on-surface-variant">
                    Pilih pesan di kolom kiri atau tunggu pengiriman baru dari formulir Kontak.
                </div>
            @endif
        </section>

    </div>
</x-layouts.admin>
