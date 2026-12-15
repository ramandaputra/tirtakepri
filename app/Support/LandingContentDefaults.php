<?php

namespace App\Support;

use InvalidArgumentException;

class LandingContentDefaults
{
    /**
     * Resolve default content array by CMS page slug.
     *
     * @return array<string, mixed>
     */
    public static function forSlug(string $slug): array
    {
        return match ($slug) {
            'beranda' => self::beranda(),
            'profil' => self::profil(),
            'info-pelanggan' => self::infoPelanggan(),
            'berita' => self::berita(),
            'kontak' => self::kontak(),
            'header-footer' => self::headerFooter(),
            default => throw new InvalidArgumentException("Unknown CMS content slug: {$slug}"),
        };
    }

    /**
     * Default structured content for the Beranda landing page.
     *
     * @return array<string, mixed>
     */
    public static function beranda(): array
    {
        return [
            'hero' => [
                'badge' => 'Budaya Bersih & Melayani',
                'headline' => 'Air Bersih Berkualitas untuk Masyarakat Kepulauan Riau',
                'subheadline' => 'Perusahaan Umum Daerah Air Minum Tirta Kepri menghadirkan layanan distribusi air minum yang aman, teruji di laboratorium, dan mudah diakses secara daring.',
                'cta_1' => 'Cek Tagihan Air',
                'cta_2' => 'Ajukan Pasang Baru',
                'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrA2eZ2MVU23a0GXUfJv4Ms-bUgaYYe_FrCuW0gQsFjaNr41JARC_FsL-tS5C4KkwnjmRzj93eV57B-cNqVU-rv_ruYCO86bgfm1-2rmNqevfOiHzY3iiuLtXKx1_i_B6FvvmlGhU163H8Tw0fDcpG3wIjCfoXRWXiV0ptu_KNRVUPdf-KuEfKeWeQBAPo4nJxGgx0z0RJwDHG6dY9yBw6xBOxSf-lB7BNb7101JfcFPCzA6PxRn6Z2PvJ0',
            ],
            'quick_services' => [
                [
                    'title' => 'Cek Tagihan',
                    'description' => 'Periksa pemakaian kubikasi dan status rekening air bulanan secara langsung.',
                    'icon' => 'receipt_long',
                    'color' => 'text-light-primary',
                    'href_type' => 'info-pelanggan',
                ],
                [
                    'title' => 'Pasang Baru',
                    'description' => 'Pendaftaran sambungan rumah baru dengan proses verifikasi cepat dan transparan.',
                    'icon' => 'plumbing',
                    'color' => 'text-light-secondary',
                    'href_type' => 'kontak',
                ],
                [
                    'title' => 'Lapor Gangguan',
                    'description' => 'Laporkan kebocoran pipa atau aliran air terhenti ke tim teknis 24 jam.',
                    'icon' => 'campaign',
                    'color' => 'text-light-tertiary',
                    'href_type' => 'kontak',
                ],
                [
                    'title' => 'Tinggi Muka Air',
                    'description' => 'Pantau ketinggian muka air waduk, kapasitas tampung, dan debit air baku.',
                    'icon' => 'water',
                    'color' => 'text-light-primary',
                    'href_type' => 'lab',
                ],
            ],
            'info_pelanggan' => [
                'periode' => 'Desember 2026',
                'advisories' => [
                    [
                        'wilayah' => 'Kec. Tanjungpinang Timur',
                        'status' => 'Pemeliharaan',
                        'keterangan' => 'Perbaikan katup pipa induk Jl. DI Panjaitan Km. 9, estimasi normal pukul 17.00 WIB.',
                    ],
                    [
                        'wilayah' => 'Kec. Bukit Bestari',
                        'status' => 'Normal',
                        'keterangan' => 'Distribusi air mengalir lancar sesuai jadwal zona layanan harian.',
                    ],
                    [
                        'wilayah' => 'Tarif Golongan & Pembayaran',
                        'status' => 'Info',
                        'keterangan' => 'Pembayaran dapat dilakukan melalui loket resmi, Bank Riau Kepri Syariah, dan kanal QRIS.',
                    ],
                ],
            ],
            'profil' => [
                'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrDkryr_nF_whYVHtg-2pwNXG-eWWYxdBpU38No6CnLpidaKsnKJEKc1RV6iJF4h2IvtOMj4833Zzss2ewaoMM6J4mm8O4rcVxxPVgE8-6Pspj4gKwFem0oHt-af3XvJcuY3rfwOnyw3dcjkUOwajvFst3GGVkI5JmJeOL2enjU5Z2gQ1lBeDfqykglLNuQpbqoO4Nsenza2dRQSG_c6MeW8i22BWXkh8cgwAJ2y-GWHKc2Xh_I3N5cyqIMtbYYy',
                'judul' => 'Mengelola Sumber Air Baku Secara Berkelanjutan di Kepulauan Riau',
                'isi' => 'Perumda Air Minum Tirta Kepri merupakan badan usaha milik daerah yang bertugas menyediakan air minum bersih, sehat, dan terjangkau bagi masyarakat Tanjungpinang, Bintan, dan wilayah layanan Kepulauan Riau.',
                'isi_sekunder' => 'Berlandaskan nilai Budaya Bersih & Melayani, kami terus memperluas jaringan perpipaan dan meningkatkan efisiensi pengolahan air minum berstandar nasional.',
                'metrics' => [
                    ['value' => '42.500+', 'label' => 'Sambungan Aktif'],
                    ['value' => '99,4%', 'label' => 'Kepatuhan Mutu'],
                    ['value' => '24 Jam', 'label' => 'Unit Reaksi Cepat'],
                ],
            ],
            'waduk' => [
                'badge' => 'Sumber Air Baku Kepulauan Riau',
                'judul' => 'Tinggi Muka Air 4 Waduk Utama',
                'deskripsi' => 'Pemantauan tinggi muka air pada empat waduk tadah hujan utama di Tanjungpinang dan Bintan guna menjaga ketahanan pasokan air bersih sepanjang tahun.',
                'items' => [
                    [
                        'nama' => 'Waduk Sei Pulai',
                        'lokasi' => 'Tanjungpinang - Bintan',
                        'tinggi_muka_air' => '+2,50 m',
                        'status' => 'Normal',
                        'image' => '/images/waduk-sei-pulai.jpg',
                    ],
                    [
                        'nama' => 'Waduk Sei Gesek',
                        'lokasi' => 'Kabupaten Bintan',
                        'tinggi_muka_air' => '+1,85 m',
                        'status' => 'Normal',
                        'image' => '/images/waduk-sei-gesek.jpg',
                    ],
                    [
                        'nama' => 'Waduk Sei Jago',
                        'lokasi' => 'Tanjung Uban',
                        'tinggi_muka_air' => '+1,40 m',
                        'status' => 'Siaga',
                        'image' => '/images/waduk-sei-jago.jpg',
                    ],
                    [
                        'nama' => 'Waduk Kolong Enam',
                        'lokasi' => 'Kijang, Bintan Timur',
                        'tinggi_muka_air' => '+2,10 m',
                        'status' => 'Normal',
                        'image' => '/images/waduk-kolong-enam.jpg',
                    ],
                ],
            ],
        ];
    }

    /**
     * Default structured content for the Profil page.
     *
     * @return array<string, mixed>
     */
    public static function profil(): array
    {
        return [
            'identitas' => [
                'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrC0D1aKhxgktSLc7wivWOLBcZggeUoaM0wkpCpa_E_nG2_nbCQQEFJ9gqm8MFjS793EkYxPnOIpXCECDwmkjXcv1ttqaouMRMzsvYbBD2CimHhXR-TFvu0RN9-NXI7hZdsqsiOsnJ-BXKoeQp1E8s-MtAVLK9I4ZRgajkXrwVvAOtTkgk5AN1bHiWcDFnW02mpRbKNVyJ8Csnlh5oWb2NYZfzkCSf_4yDet06ICSVK9XCb3SJkHwB99EbX1jYo',
                'judul' => 'Melayani Kebutuhan Air Minum Masyarakat Kepulauan Riau',
                'deskripsi' => 'Perusahaan Umum Daerah Air Minum Tirta Kepri adalah Badan Usaha Milik Daerah (BUMD) Pemerintah Provinsi Kepulauan Riau yang berfokus pada pengelolaan sumber air baku, pengolahan air minum, dan distribusi ke pelanggan.',
                'deskripsi_sekunder' => 'Beroperasi dengan semangat Budaya Bersih & Melayani, kami melayani wilayah Kota Tanjungpinang dan Kabupaten Bintan melalui sistem perpipaan terpadu dan pemantauan kualitas air berkelanjutan.',
                'tahun_berdiri' => '1982',
                'pelanggan_aktif' => '42.500+',
                'kapasitas_produksi' => '450 L/dt',
            ],
            'visi_misi' => [
                'visi' => 'Menjadi Perusahaan Umum Daerah Air Minum yang Profesional, Mandiri, dan Terpercaya dalam Mewujudkan Akses Air Minum Layak dan Berkelanjutan di Provinsi Kepulauan Riau.',
                'misi' => [
                    'Menjamin kualitas, kuantitas, dan kontinuitas air minum sesuai standar Permenkes RI.',
                    'Memperluas cakupan jaringan distribusi dan konservasi waduk tadah hujan di wilayah layanan.',
                    'Meningkatkan mutu pelayanan pelanggan melalui digitalisasi informasi tagihan dan pengaduan 24 jam.',
                    'Menerapkan tata kelola perusahaan yang transparan, akuntabel, dan berorientasi pada pelayanan publik.',
                ],
            ],
            'direksi' => [
                'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrAQBVRxANriSo5JAhe3q-4HNWmp-5xjn9vziQWyIkkSfUt1P6EDhKbHS2f-IaN20i_MiM4mRnq-gqihK534nn09YahFu_kln5VvusV3QQf7yHcuj8fX96ywI7Njrf42pXYCFWaTfuxUQ9Miw2kKZHVhcuoUoat23fSL7aehaWl-tTQ1R2Ec8--tt9FCSKaZ_kwkd9q-xXdPnJNV-AEDwZmkBuqSpOE4TbIg3W8mtgvbeaHet4xMCV5J',
                'nama' => 'Ir. Ahmad Fauzi, M.T.',
                'kutipan' => 'Fokus utama kami adalah menjaga keandalan pasokan air baku dari waduk tadah hujan serta mempercepat respons tim teknis terhadap setiap kebutuhan pelanggan.',
                'bidang' => [
                    [
                        'nama' => 'Umum',
                        'icon' => 'corporate_fare',
                        'color' => 'text-light-primary',
                        'deskripsi' => 'Pengelolaan administrasi perkantoran, kesekretariatan, kepegawaian, aset, dan rumah tangga perusahaan.',
                    ],
                    [
                        'nama' => 'Produksi',
                        'icon' => 'water_drop',
                        'color' => 'text-light-secondary',
                        'deskripsi' => 'Pengoperasian instalasi pengolahan air, pengelolaan waduk air baku, dan pengawasan kualitas air minum.',
                    ],
                    [
                        'nama' => 'Teknik',
                        'icon' => 'engineering',
                        'color' => 'text-light-primary',
                        'deskripsi' => 'Perencanaan, pembangunan, dan pemeliharaan jaringan perpipaan transmisi serta distribusi pelanggan.',
                    ],
                    [
                        'nama' => 'Hubungan Pelanggan',
                        'icon' => 'support_agent',
                        'color' => 'text-light-secondary',
                        'deskripsi' => 'Layanan sambungan baru, pencatatan meter air, informasi rekening, dan pusat pengaduan pelanggan.',
                    ],
                    [
                        'nama' => 'Keuangan',
                        'icon' => 'account_balance',
                        'color' => 'text-light-primary',
                        'deskripsi' => 'Tata kelola anggaran pendapatan dan belanja, akuntansi, penagihan, serta pelaporan keuangan transparan.',
                    ],
                    [
                        'nama' => 'Pusat Informasi dan Pelaporan',
                        'icon' => 'analytics',
                        'color' => 'text-light-secondary',
                        'deskripsi' => 'Pengelolaan sistem informasi layanan, integrasi data operasional, dan pelaporan kinerja perusahaan.',
                    ],
                ],
            ],
            'infrastruktur' => [
                'units' => [
                    [
                        'kategori' => 'Waduk & IPA',
                        'nama' => 'Waduk Sei Pulai',
                        'deskripsi' => 'Menyuplai air baku utama untuk wilayah Tanjungpinang Barat, Tanjungpinang Kota, dan Bukit Bestari.',
                    ],
                    [
                        'kategori' => 'Waduk & IPA',
                        'nama' => 'Waduk Sei Gesek',
                        'deskripsi' => 'Mendukung distribusi air bersih kawasan Tanjungpinang Timur serta Kabupaten Bintan.',
                    ],
                    [
                        'kategori' => 'Unit Layanan',
                        'nama' => 'Cabang Kijang',
                        'deskripsi' => 'Melayani pelanggan rumah tangga, komersial, dan pelabuhan di Kecamatan Bintan Timur.',
                    ],
                    [
                        'kategori' => 'Unit Layanan',
                        'nama' => 'Cabang Tanjung Uban',
                        'deskripsi' => 'Menjangkau wilayah Bintan Utara dan kawasan industri strategis dengan layanan teknis siaga.',
                    ],
                ],
                'wilayah_layanan' => 'Kota Tanjungpinang dan Kabupaten Bintan (Bintan Timur & Bintan Utara)',
            ],
        ];
    }

    /**
     * Default structured content for the Info Pelanggan page.
     *
     * @return array<string, mixed>
     */
    public static function infoPelanggan(): array
    {
        return [
            'cek_tagihan' => [
                'periode' => 'Desember 2026',
                'batas_bayar' => 'Tanggal 1 – 20 setiap bulan',
                'contoh_id' => '0104-002891',
            ],
            'kanal_pembayaran' => [
                [
                    'title' => 'Perbankan',
                    'icon' => 'account_balance',
                    'color' => 'text-light-primary',
                    'detail' => 'Bank Riau Kepri Syariah & ATM Bersama (Teller, Mobile Banking, Virtual Account)',
                ],
                [
                    'title' => 'Digital & QRIS',
                    'icon' => 'qr_code_2',
                    'color' => 'text-light-secondary',
                    'detail' => 'QRIS & Dompet Digital pada loket resmi atau aplikasi pembayaran mitra',
                ],
                [
                    'title' => 'Loket & Ritel',
                    'icon' => 'storefront',
                    'color' => 'text-light-primary',
                    'detail' => 'Kantor Pusat Tanjungpinang, Cabang Kijang, serta gerai ritel terdekat',
                ],
            ],
            'tarif' => [
                [
                    'kode' => 'S1',
                    'kategori' => 'Sosial Umum (Hidran, Rumah Ibadah)',
                    'tier_1' => 'Rp 1.850',
                    'tier_2' => 'Rp 2.400',
                    'tier_3' => 'Rp 3.100',
                ],
                [
                    'kode' => 'R1',
                    'kategori' => 'Rumah Tangga Sederhana',
                    'tier_1' => 'Rp 2.800',
                    'tier_2' => 'Rp 3.600',
                    'tier_3' => 'Rp 4.750',
                ],
                [
                    'kode' => 'R2',
                    'kategori' => 'Rumah Tangga Menengah',
                    'tier_1' => 'Rp 3.900',
                    'tier_2' => 'Rp 5.200',
                    'tier_3' => 'Rp 6.800',
                ],
                [
                    'kode' => 'N1',
                    'kategori' => 'Niaga Kecil & Usaha Mikro',
                    'tier_1' => 'Rp 6.500',
                    'tier_2' => 'Rp 8.200',
                    'tier_3' => 'Rp 10.400',
                ],
                [
                    'kode' => 'I1',
                    'kategori' => 'Industri & Kawasan Pelabuhan',
                    'tier_1' => 'Rp 9.800',
                    'tier_2' => 'Rp 12.500',
                    'tier_3' => 'Rp 15.600',
                ],
            ],
            'jadwal_pengaliran' => [
                [
                    'wilayah' => 'Tanjungpinang Timur',
                    'status' => 'Pemeliharaan',
                    'keterangan' => 'Perbaikan katup pipa induk Jl. DI Panjaitan Km. 9. Normal kembali pukul 17.00 WIB.',
                    'diperbarui' => '14 Des 2026',
                ],
                [
                    'wilayah' => 'Bukit Bestari',
                    'status' => 'Normal',
                    'keterangan' => 'Distribusi air bersih mengalir normal sesuai jadwal zona layanan harian dari Waduk Sei Pulai.',
                    'diperbarui' => '14 Des 2026',
                ],
                [
                    'wilayah' => 'Bintan Timur (Kijang)',
                    'status' => 'Normal',
                    'keterangan' => 'Tekanan pipa distribusi stabil untuk seluruh area pelanggan rumah tangga dan pelabuhan.',
                    'diperbarui' => '14 Des 2026',
                ],
            ],
            'pasang_baru' => [
                [
                    'tahap' => 'Tahap Pertama',
                    'judul' => 'Siapkan Berkas',
                    'deskripsi' => 'Fotokopi KTP, Kartu Keluarga, dan denah lokasi bangunan calon pelanggan.',
                    'label_color' => 'text-light-primary',
                ],
                [
                    'tahap' => 'Tahap Kedua',
                    'judul' => 'Survei Lapangan',
                    'deskripsi' => 'Tim teknis meninjau ketersediaan jaringan pipa di depan lokasi rumah Anda.',
                    'label_color' => 'text-light-primary',
                ],
                [
                    'tahap' => 'Tahap Ketiga',
                    'judul' => 'Pembayaran Biaya',
                    'deskripsi' => 'Pelunasan biaya pemasangan resmi sesuai rincian anggaran teknis.',
                    'label_color' => 'text-light-primary',
                ],
                [
                    'tahap' => 'Tahap Keempat',
                    'judul' => 'Instalasi Meteran',
                    'deskripsi' => 'Pemasangan pipa dinas serta meter air dilakukan maksimal 7 hari kerja.',
                    'label_color' => 'text-light-secondary',
                ],
            ],
        ];
    }

    /**
     * Default structured content for the Kontak page.
     *
     * @return array<string, mixed>
     */
    public static function kontak(): array
    {
        return [
            'saluran' => [
                'call_center' => [
                    'value' => '(0771) 21540',
                    'keterangan' => 'Layanan pengaduan kebocoran pipa induk dan gangguan distribusi darurat.',
                ],
                'whatsapp' => [
                    'value' => '+62 811-700-8320',
                    'keterangan' => 'Kirim foto angka meteran atau titik lokasi gangguan pipa untuk tindak lanjut cepat.',
                ],
                'email' => [
                    'value' => 'layanan@tirtakepri.co.id',
                    'keterangan' => 'Korespondensi resmi instansi, permohonan data, dan layanan administrasi pelanggan.',
                ],
            ],
            'kantor_pusat' => [
                'image' => 'https://lh3.googleusercontent.com/aida/ALJJyrC0D1aKhxgktSLc7wivWOLBcZggeUoaM0wkpCpa_E_nG2_nbCQQEFJ9gqm8MFjS793EkYxPnOIpXCECDwmkjXcv1ttqaouMRMzsvYbBD2CimHhXR-TFvu0RN9-NXI7hZdsqsiOsnJ-BXKoeQp1E8s-MtAVLK9I4ZRgajkXrwVvAOtTkgk5AN1bHiWcDFnW02mpRbKNVyJ8Csnlh5oWb2NYZfzkCSf_4yDet06ICSVK9XCb3SJkHwB99EbX1jYo',
                'alamat' => 'Jl. Basuki Rahmat No. 12, Tanjungpinang, Kepulauan Riau 29124',
                'senin_kamis' => '08.00 – 16.00 WIB',
                'jumat' => '08.00 – 16.30 WIB',
                'urc' => 'Siaga 24 Jam',
            ],
            'formulir' => [
                'judul' => 'Kirim Pesan atau Laporan Gangguan',
                'kategori' => 'Pengaduan Gangguan / Kebocoran Pipa | Pendaftaran Pasang Baru | Informasi Tagihan & Koreksi Meter | Permohonan Informasi & Kerja Sama',
                'pesan_konfirmasi' => 'Terima kasih, pesan Anda telah diterima oleh tim layanan Tirta Kepri.',
            ],
            'cabang' => [
                [
                    'wilayah' => 'Tanjungpinang',
                    'label' => 'Wilayah Tanjungpinang',
                    'color' => 'text-light-primary',
                    'nama' => 'Kantor Pusat & Loket Utama',
                    'alamat' => 'Jl. Basuki Rahmat No. 12, Bukit Bestari, Kota Tanjungpinang.',
                ],
                [
                    'wilayah' => 'Bintan Timur',
                    'label' => 'Wilayah Bintan Timur',
                    'color' => 'text-light-secondary',
                    'nama' => 'Kantor Cabang Kijang',
                    'alamat' => 'Jl. Barek Motor No. 45, Kijang Kota, Kabupaten Bintan.',
                ],
                [
                    'wilayah' => 'Bintan Utara',
                    'label' => 'Wilayah Bintan Utara',
                    'color' => 'text-light-secondary',
                    'nama' => 'Kantor Cabang Tanjung Uban',
                    'alamat' => 'Jl. Hang Tuah No. 18, Tanjung Uban, Kabupaten Bintan.',
                ],
            ],
        ];
    }

    /**
     * Default structured content for the featured Berita article.
     *
     * @return array<string, mixed>
     */
    public static function berita(): array
    {
        return [
            'judul' => 'Optimalisasi Cadangan Air Baku Waduk Tadah Hujan Hadapi Musim Kemarau 2027',
            'permalink' => 'optimalisasi-cadangan-air-baku-waduk-tadah-hujan',
            'isi' => "TANJUNGPINANG — Perusahaan Umum Daerah (Perumda) Air Minum Tirta Kepri terus memperkuat langkah antisipasi menghadapi musim kemarau 2027 dengan melakukan optimalisasi cadangan air baku pada Waduk Tadah Hujan Sei Pulai dan Waduk Sei Gesek.\n\nKegiatan pemeliharaan meliputi pengerukan sedimen di area pintu masuk air baku, pemeriksaan katup pengatur debit, serta pembersihan daerah tangkapan air bersama masyarakat sekitar.\n\nDirektur Utama Perumda Air Minum Tirta Kepri, Ir. Ahmad Fauzi, M.T., menyampaikan bahwa saat ini tinggi muka air waduk berada pada level aman (+14,2 meter) dengan total kapasitas tampung mencapai 12,8 juta meter kubik.\n\nSelain menjaga keandalan waduk, tim teknis juga mengimbau seluruh pelanggan untuk menggunakan air secara bijak serta melaporkan apabila menemukan kebocoran pipa distribusi melalui Call Center 24 Jam di (0771) 21540.",
            'ringkasan' => 'Perumda Air Minum Tirta Kepri memperkuat pemeliharaan pintu air serta pengerukan sedimen di Waduk Sei Pulai dan Waduk Sei Gesek guna memastikan kapasitas tampung tetap optimal sepanjang tahun.',
            'status_artikel' => 'Terbit',
            'tanggal_publikasi' => '14 Desember 2026, 09:00 WIB',
            'penulis' => 'Admin Humas',
            'kategori' => ['Berita Utama (Featured)', 'Berita Perusahaan'],
            'featured_image' => 'https://lh3.googleusercontent.com/aida/ALJJyrD3Q28V5yrIm3Wjdj02-UxnfiWfzwXihBEk2IPB5riL9TozWNO4cA-m8ddE8VoiXFKyE1Ajc3e3fRL5Y80wN4QzfmmyemoZjLRyeB_0QJmwq9U3-wZowQKqtH7mPd25c2lt6AZrrS4d2eYLACcS-i4Mw2uepVWCN-fMT1D4-4weGHEVQMCBc6zFoT-lEKf2Q9mw86oG3SMkGqGmLKoipZYRbW3VnI55OJFtR55lf_iQrw6Q4VKT04cB4mQ',
        ];
    }

    /**
     * Default structured content for the global Header & Footer.
     *
     * @return array<string, mixed>
     */
    public static function headerFooter(): array
    {
        return [
            'header' => [
                'logo' => 'https://lh3.googleusercontent.com/aida/ALJJyrC2gVtzOAJbXgSdwxAvJk_213v0Ej_UTSKXAeTM7tZxPvzmUJPyJDzo02n0HAcii9S4j74SpZ7thmkgKVGJdC4vgCF5KPVjhnMa-UYRmSHgPSpJ9O8UqzWSwvqaToT4UzW1aCagg64v4Zi6XDF_Mqk-gf9EVnnX2GJoyyMJNxjl_QNgKyiIaIajWCr27bhsp2_DikdHb3XhEYB7XhQzB2U-nTRY56C2wXBRWQqwzJuQUTzyTP97-gMNdVE',
                'nama_instansi' => 'Perumda Air Minum',
                'subjudul_brand' => 'Tirta Kepri',
                'top_bar_kiri' => 'Call Center: (0771) 21540',
                'top_bar_kanan' => 'Layanan Kantor: Senin–Jumat, 08.00–16.00 WIB',
                'cta_label' => 'Cek Tagihan',
            ],
            'navbar' => [
                ['key' => 'beranda', 'label' => 'Beranda', 'visible' => true],
                ['key' => 'profil', 'label' => 'Profil', 'visible' => true],
                ['key' => 'info-pelanggan', 'label' => 'Info Pelanggan', 'visible' => true],
                ['key' => 'berita', 'label' => 'Berita', 'visible' => true],
                ['key' => 'kontak', 'label' => 'Kontak', 'visible' => true],
            ],
            'footer' => [
                'deskripsi' => 'Perusahaan Umum Daerah Air Minum Tirta Kepri. Melayani kebutuhan air minum bersih dan sehat bagi masyarakat Kepulauan Riau.',
                'kantor' => [
                    'alamat' => 'Jl. Basuki Rahmat No. 12, Tanjungpinang, Kepulauan Riau',
                    'telepon' => '(0771) 21540',
                    'peta_url' => 'https://maps.google.com/?q=Tirta+Kepri+Tanjungpinang',
                ],
                'navigasi' => [
                    ['label' => 'Beranda', 'tautan' => 'Halaman Beranda'],
                    ['label' => 'Profil', 'tautan' => 'Halaman Profil'],
                    ['label' => 'Info Pelanggan', 'tautan' => 'Halaman Info Pelanggan'],
                    ['label' => 'Berita', 'tautan' => 'Halaman Berita'],
                    ['label' => 'Kontak', 'tautan' => 'Halaman Kontak'],
                ],
                'layanan' => [
                    ['label' => 'Cek Tagihan Air', 'tautan' => 'Info Pelanggan → Cek Tagihan'],
                    ['label' => 'Pendaftaran Pasang Baru', 'tautan' => 'Kontak → Formulir Pasang Baru'],
                    ['label' => 'Pengaduan Kebocoran 24 Jam', 'tautan' => 'Kontak → Formulir Pengaduan'],
                    ['label' => 'Info Waduk Tadah Hujan', 'tautan' => 'Beranda → Waduk Tadah Hujan'],
                ],
                'hak_cipta' => '© 2026 Perusahaan Umum Daerah Air Minum Tirta Kepri. Hak Cipta Dilindungi.',
            ],
        ];
    }

    /**
     * Resolve human-readable CMS destination strings or URLs into valid href targets.
     */
    public static function resolveNavigationHref(string $target, bool $isHome, string $activeNav): string
    {
        $trimmed = trim($target);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/') || str_starts_with($trimmed, '#')) {
            return $trimmed;
        }

        $homeBase = $isHome ? '' : route('home');

        return match ($trimmed) {
            'Halaman Beranda' => $isHome ? '#beranda' : route('home').'#beranda',
            'Halaman Profil' => route('profil'),
            'Halaman Info Pelanggan' => route('info-pelanggan'),
            'Halaman Berita' => route('berita'),
            'Halaman Kontak' => route('kontak'),
            'Info Pelanggan → Cek Tagihan' => $activeNav === 'info-pelanggan' ? '#cek-tagihan' : ($isHome ? '#info-pelanggan' : route('info-pelanggan')),
            'Kontak → Formulir Pasang Baru', 'Kontak → Formulir Pengaduan' => $activeNav === 'kontak' ? '#formulir-kontak' : ($isHome ? '#kontak' : route('kontak').'#formulir-kontak'),
            'Beranda → Waduk Tadah Hujan', 'Beranda → Tinggi Muka Air' => $homeBase.'#lab',
            default => route('home'),
        };
    }

    /**
     * Merge stored CMS data over default structure for a given slug.
     *
     * @param  array<string, mixed>|null  $stored
     * @return array<string, mixed>
     */
    public static function mergeForSlug(string $slug, ?array $stored): array
    {
        $defaults = self::forSlug($slug);

        if ($stored === null) {
            return $defaults;
        }

        $merged = array_replace_recursive($defaults, $stored);

        if ($slug === 'berita' && isset($stored['kategori']) && is_array($stored['kategori'])) {
            $merged['kategori'] = array_values($stored['kategori']);
        }

        if ($slug === 'profil') {
            unset($merged['direksi']['divisi']);
        }

        return $merged;
    }

    /**
     * Merge stored CMS data over Beranda default structure.
     *
     * @param  array<string, mixed>|null  $stored
     * @return array<string, mixed>
     */
    public static function mergeWithDefaults(?array $stored): array
    {
        return self::mergeForSlug('beranda', $stored);
    }
}
