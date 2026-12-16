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
            'berita-banner' => self::beritaBanner(),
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
                'image' => '/images/herobg.png',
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
                'badge' => 'Info Pelanggan',
                'judul' => 'Layanan Tagihan & Informasi Distribusi',
                'deskripsi' => 'Masukkan nomor sambungan (9 atau 5 digit terakhir) untuk mengecek tagihan pascabayar serta memantau jadwal distribusi air terkini.',
                'gangguan_judul' => 'Info Gangguan & Giliran Air',
                'gangguan_subjudul' => 'Status distribusi & pengaliran wilayah layanan Tirta Kepri',
                'periode' => 'Desember 2026',
                'advisories' => [
                    [
                        'wilayah' => 'Wilayah Tanjungpinang',
                        'status' => 'Gangguan',
                        'keterangan' => self::tanjungpinangAdvisoryText(),
                    ],
                    [
                        'wilayah' => 'Wilayah Tanjung Uban',
                        'status' => 'Normal',
                        'keterangan' => 'Saat ini belum ada gangguan maupun pemeliharaan jaringan; distribusi normal.',
                    ],
                    [
                        'wilayah' => 'Wilayah Kijang',
                        'status' => 'Normal',
                        'keterangan' => 'Saat ini belum ada gangguan maupun jadwal giliran air; aliran tetap stabil.',
                    ],
                ],
            ],
            'profil' => [
                'badge' => 'Profil Perusahaan',
                'image' => '/images/SEI PULAI.png',
                'judul' => 'Mengelola Sumber Air Baku Secara Berkelanjutan di Kepulauan Riau',
                'isi' => 'Perumda Air Minum Tirta Kepri merupakan badan usaha milik daerah yang bertugas menyediakan air minum bersih, sehat, dan terjangkau bagi masyarakat Tanjungpinang, Bintan, dan wilayah layanan Kepulauan Riau.',
                'isi_sekunder' => 'Berlandaskan nilai Budaya Bersih & Melayani, kami terus memperluas jaringan perpipaan dan meningkatkan efisiensi pengolahan air minum berstandar nasional.',
                'metrics_judul' => 'Kami memiliki pelanggan aktif di 3 wilayah Pulau Bintan',
                'metrics' => [
                    ['value' => '18.907', 'label' => 'Wilayah Tanjungpinang'],
                    ['value' => '2.703', 'label' => 'Wilayah Tanjung Uban'],
                    ['value' => '1.422', 'label' => 'Wilayah Kijang'],
                ],
            ],
            'waduk' => [
                'badge' => 'Sumber Air Baku Kepulauan Riau',
                'judul' => 'Tinggi Muka Air 4 Waduk Utama',
                'deskripsi' => 'Pemantauan tinggi muka air pada empat waduk tadah hujan utama di Tanjungpinang dan Bintan guna menjaga ketahanan pasokan air bersih sepanjang tahun.',
                'items' => [
                    [
                        'nama' => 'Waduk Sei Pulai',
                        'lokasi' => '',
                        'tinggi_muka_air' => '2.50 m',
                        'status' => 'Normal',
                        'image' => '/images/SEI PULAI.png',
                    ],
                    [
                        'nama' => 'Waduk Sei Gesek',
                        'lokasi' => '',
                        'tinggi_muka_air' => '1.85 m',
                        'status' => 'Normal',
                        'image' => '/images/SEI GESEK.png',
                    ],
                    [
                        'nama' => 'Waduk Sei Jago',
                        'lokasi' => '',
                        'tinggi_muka_air' => '1.40 m',
                        'status' => 'Siaga',
                        'image' => '/images/SEI JAGO.png',
                    ],
                    [
                        'nama' => 'Waduk Kolong Enam',
                        'lokasi' => '',
                        'tinggi_muka_air' => '2.10 m',
                        'status' => 'Normal',
                        'image' => '/images/Kolong Enam.png',
                    ],
                ],
            ],
            'mitra' => [
                'badge' => 'Jejaring Kerja Sama Resmi',
                'judul' => 'Mitra Kami',
                'deskripsi' => 'Institusi perbankan, jaringan gerai pembayaran, dan mitra kanal digital resmi Perumda Air Minum Tirta Kepri.',
                'items' => [
                    ['nama' => 'Bimasakti (Alterra)', 'image' => '/images/mitra/mitra-1.png'],
                    ['nama' => 'BPR Duta Kepulauan Riau', 'image' => '/images/mitra/mitra-2.png'],
                    ['nama' => 'Pos Indonesia', 'image' => '/images/mitra/mitra-3.png'],
                    ['nama' => 'BRK Syariah', 'image' => '/images/mitra/mitra-4.png'],
                    ['nama' => 'PPOB Interlink Solusi Mandiri', 'image' => '/images/mitra/mitra-5.png'],
                    ['nama' => 'Sepulsa', 'image' => '/images/mitra/mitra-6.png'],
                    ['nama' => 'Kredivo', 'image' => '/images/mitra/mitra-7.png'],
                    ['nama' => 'Shopee', 'image' => '/images/mitra/mitra-8.png'],
                ],
            ],
            'berita_section' => [
                'badge' => 'Berita & Pengumuman',
                'judul' => 'Kabar Terbaru Tirta Kepri',
                'cta_label' => 'Lihat Semua Arsip',
            ],
            'kontak_section' => [
                'badge' => 'Kontak Kami',
                'judul' => 'Pusat Layanan & Pengaduan Pelanggan',
                'deskripsi' => 'Hubungi kantor pusat atau sampaikan laporan gangguan distribusi air bersih melalui formulir di samping.',
                'form_judul' => 'Kirim Pesan atau Laporan',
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
            'banner' => [
                'breadcrumb' => 'Profil Perusahaan',
                'judul' => 'Profil Perumda Air Minum Tirta Kepri',
                'deskripsi' => 'Mengenal sejarah, visi, misi, tata kelola organisasi, serta infrastruktur penyediaan air minum bersih di Provinsi Kepulauan Riau.',
            ],
            'identitas' => [
                'badge' => 'Tentang Kami',
                'image' => '/images/kantor.png',
                'judul' => 'Melayani Kebutuhan Air Minum Masyarakat Kepulauan Riau',
                'deskripsi' => 'Perusahaan Umum Daerah Air Minum Tirta Kepri adalah Badan Usaha Milik Daerah (BUMD) Pemerintah Provinsi Kepulauan Riau yang berfokus pada pengelolaan sumber air baku, pengolahan air minum, dan distribusi ke pelanggan.',
                'deskripsi_sekunder' => 'Beroperasi dengan semangat Budaya Bersih & Melayani, kami melayani wilayah Kota Tanjungpinang dan Kabupaten Bintan melalui sistem perpipaan terpadu dan pemantauan kualitas air berkelanjutan.',
                'tahun_berdiri' => '1971',
                'tahun_berdiri_label' => 'Tahun Berdiri',
                'pelanggan_aktif' => '23.032',
                'pelanggan_aktif_label' => 'Pelanggan Aktif',
                'kapasitas_produksi' => '3 Wilayah',
                'kapasitas_produksi_label' => 'Wilayah Layanan',
            ],
            'visi_misi' => [
                'section_badge' => 'Arah & Komitmen',
                'section_judul' => 'Visi & Misi Perusahaan',
                'visi' => 'Menjadi Salah Satu Perusahaan Umum Daerah Air Minum Unggulan Di Provinsi Kepulauan Riau.',
                'misi' => [
                    'Memberikan pelayanan air minum kepada masyarakat dengan kuantitas, kontinuitas dan kualitas yang memenuhi persyaratan.',
                    'Mengembangkan air siap minum secara berkesinambungan.',
                    'Meminimalkan keluhan pelanggan dengan mengutamakan Pelayanan Prima.',
                    'Memperlakukan pekerja sebagai aset strategis dan mengembangkannya secara optimal.',
                    'Mengelola perusahaan dengan menerapkan prinsip kewajaran, transparansi, akuntabilitas dan responsibilitas sebagai bentuk pelaksanaan Good Corporate Governance.',
                    'Menjadikan perusahaan sebagai salah satu sumber Pendapatan Asli Daerah.',
                    'Melaksanakan seluruh aktifitas perusahaan yang berwawasan lingkungan.',
                ],
            ],
            'direksi' => [
                'section_badge' => 'Kepemimpinan',
                'section_judul' => 'Direksi & Bidang Operasional',
                'image' => '/images/direktur.png',
                'nama' => 'Ir. H. Abdul Kholik Fajdawani, M. M.',
                'kutipan' => 'Assalamualaikum Wr. Wb. Sejak 1971, Perumda Air Minum Tirta Kepri terus meningkatkan pelayanan air minum melalui pembangunan Waduk Sungai Gesek dan perbaikan jaringan distribusi. Melalui situs www.tirtakepri.co.id, pelanggan dapat mengikuti perkembangan kami sekaligus mendukung Budaya Bersih dan Melayani untuk menjadi salah satu perusahaan air minum unggulan di Provinsi Kepulauan Riau.',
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
                'section_badge' => 'Infrastruktur Utama',
                'section_judul' => 'Unit Produksi & Wilayah Layanan',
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
            'banner' => [
                'breadcrumb' => 'Info Pelanggan',
                'judul' => 'Pusat Informasi & Layanan Pelanggan',
                'deskripsi' => 'Periksa tagihan rekening air bulanan, daftar tarif golongan pelanggan, jadwal distribusi air, serta panduan pasang sambungan baru.',
            ],
            'cek_tagihan' => [
                'periode' => 'Desember 2026',
                'batas_bayar' => 'Tanggal 1 – 20 setiap bulan',
                'contoh_id' => '090802891',
            ],
            'tarif_section' => [
                'badge' => 'Transparansi Tarif',
                'judul' => 'Tarif Air Minum per Golongan',
                'deskripsi' => 'Struktur tarif progresif per blok pemakaian, beban tetap bulanan, biaya administrasi, dan denda keterlambatan resmi Perumda Air Minum Tirta Kepri.',
            ],
            'jadwal_section' => [
                'badge' => 'Status Distribusi',
                'judul' => 'Jadwal Pengaliran & Pemeliharaan',
            ],
            'pasang_baru_section' => [
                'badge' => 'Sambungan Baru',
                'judul' => 'Alur Pendaftaran Pasang Baru',
                'cta_label' => 'Ajukan Pasang Baru',
            ],
            'kanal_pembayaran' => [
                [
                    'title' => 'Loket Kantor Pusat',
                    'icon' => 'apartment',
                    'color' => 'text-light-primary',
                    'detail' => 'Loket Kantor Pusat Jl. MT Haryono No.87 Tanjungpinang',
                ],
                [
                    'title' => 'Loket Cabang Tanjung Uban',
                    'icon' => 'store',
                    'color' => 'text-light-secondary',
                    'detail' => 'Loket Kantor Cabang Jl. Bhakti Praja Nomor 69 Tanjung Uban',
                ],
                [
                    'title' => 'Loket Cabang Kijang',
                    'icon' => 'store',
                    'color' => 'text-light-primary',
                    'detail' => 'Loket Kantor Cabang Jl. Kolong Enam Kijang',
                ],
                [
                    'title' => 'Loket POSPay',
                    'icon' => 'local_post_office',
                    'color' => 'text-light-secondary',
                    'detail' => 'Loket POSPay (PT. Pos Indonesia)',
                ],
                [
                    'title' => 'Loket Griya Bayar',
                    'icon' => 'payments',
                    'color' => 'text-light-primary',
                    'detail' => 'Loket Griya Bayar (PT. MKM)',
                ],
                [
                    'title' => 'Bank Riau Kepri',
                    'icon' => 'account_balance',
                    'color' => 'text-light-secondary',
                    'detail' => 'Teller Bank Riau Kepri',
                ],
                [
                    'title' => 'Indomaret',
                    'icon' => 'storefront',
                    'color' => 'text-light-primary',
                    'detail' => 'Indomaret',
                ],
            ],
            'pembayaran_online' => [
                'Shopee',
                'Tokopedia',
                'Bukalapak',
                'Lazada',
                'Blibli',
                'Dana',
                'Gojek',
                'LinkAja',
                'Kredivo',
                'Sepulsa',
                'FASTPay',
            ],
            'tarif' => [
                [
                    'no' => '1',
                    'kelompok_key' => 'kelompok_1',
                    'kelompok' => 'Kelompok I',
                    'subkelompok' => 'A. Sosial Umum',
                    'kode' => '1.A.a',
                    'kategori' => 'a. Hidran Umum / Kran Umum',
                    'tier_1' => 'Rp 2.000',
                    'tier_2' => 'Rp 2.000',
                    'tier_3' => 'Rp 2.000',
                    'tier_4' => 'Rp 2.700',
                ],
                [
                    'no' => '1',
                    'kelompok_key' => 'kelompok_1',
                    'kelompok' => 'Kelompok I',
                    'subkelompok' => 'A. Sosial Umum',
                    'kode' => '1.A.b',
                    'kategori' => 'b. Kamar Mandi Umum / WC Umum',
                    'tier_1' => 'Rp 2.300',
                    'tier_2' => 'Rp 2.300',
                    'tier_3' => 'Rp 2.300',
                    'tier_4' => 'Rp 2.900',
                ],
                [
                    'no' => '1',
                    'kelompok_key' => 'kelompok_1',
                    'kelompok' => 'Kelompok I',
                    'subkelompok' => 'B. Sosial Khusus',
                    'kode' => '1.B.a',
                    'kategori' => 'a. Tempat Ibadah / Yayasan Sosial / Sekolah Negeri / Swasta / Bank Sampah',
                    'tier_1' => 'Rp 2.400',
                    'tier_2' => 'Rp 2.900',
                    'tier_3' => 'Rp 3.500',
                    'tier_4' => 'Rp 4.700',
                ],
                [
                    'no' => '1',
                    'kelompok_key' => 'kelompok_1',
                    'kelompok' => 'Kelompok I',
                    'subkelompok' => 'B. Sosial Khusus',
                    'kode' => '1.B.b',
                    'kategori' => 'b. Kelompok MBR',
                    'tier_1' => 'Rp 2.600',
                    'tier_2' => 'Rp 3.850',
                    'tier_3' => 'Rp 5.350',
                    'tier_4' => 'Rp 7.500',
                ],
                [
                    'no' => '1',
                    'kelompok_key' => 'kelompok_1',
                    'kelompok' => 'Kelompok I',
                    'subkelompok' => 'B. Sosial Khusus',
                    'kode' => '1.B.c',
                    'kategori' => 'c. RSU Pemerintah / Puskesmas / Klinik Pemerintah',
                    'tier_1' => 'Rp 2.800',
                    'tier_2' => 'Rp 4.000',
                    'tier_3' => 'Rp 5.600',
                    'tier_4' => 'Rp 7.800',
                ],
                [
                    'no' => '2',
                    'kelompok_key' => 'kelompok_2',
                    'kelompok' => 'Kelompok II',
                    'subkelompok' => null,
                    'kode' => '2.A',
                    'kategori' => 'A. Rumah Tangga I',
                    'tier_1' => 'Rp 3.400',
                    'tier_2' => 'Rp 4.000',
                    'tier_3' => 'Rp 5.800',
                    'tier_4' => 'Rp 8.200',
                ],
                [
                    'no' => '2',
                    'kelompok_key' => 'kelompok_2',
                    'kelompok' => 'Kelompok II',
                    'subkelompok' => null,
                    'kode' => '2.B',
                    'kategori' => 'B. Rumah Tangga II',
                    'tier_1' => 'Rp 3.600',
                    'tier_2' => 'Rp 4.300',
                    'tier_3' => 'Rp 6.200',
                    'tier_4' => 'Rp 8.600',
                ],
                [
                    'no' => '2',
                    'kelompok_key' => 'kelompok_2',
                    'kelompok' => 'Kelompok II',
                    'subkelompok' => null,
                    'kode' => '2.C',
                    'kategori' => 'C. Rumah Tangga III',
                    'tier_1' => 'Rp 4.000',
                    'tier_2' => 'Rp 4.600',
                    'tier_3' => 'Rp 6.500',
                    'tier_4' => 'Rp 9.000',
                ],
                [
                    'no' => '2',
                    'kelompok_key' => 'kelompok_2',
                    'kelompok' => 'Kelompok II',
                    'subkelompok' => null,
                    'kode' => '2.D',
                    'kategori' => 'D. Rumah Tangga IV',
                    'tier_1' => 'Rp 4.200',
                    'tier_2' => 'Rp 5.000',
                    'tier_3' => 'Rp 7.000',
                    'tier_4' => 'Rp 9.200',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'subkelompok' => null,
                    'kode' => '3.A',
                    'kategori' => 'A. Perguruan Tinggi Negeri / Swasta',
                    'tier_1' => 'Rp 4.300',
                    'tier_2' => 'Rp 5.800',
                    'tier_3' => 'Rp 7.900',
                    'tier_4' => 'Rp 10.300',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'subkelompok' => null,
                    'kode' => '3.B',
                    'kategori' => 'B. Pemerintahan / Hankam / TNI / Polri / Asing / Parpol',
                    'tier_1' => 'Rp 4.500',
                    'tier_2' => 'Rp 6.000',
                    'tier_3' => 'Rp 8.200',
                    'tier_4' => 'Rp 10.600',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'subkelompok' => null,
                    'kode' => '3.C',
                    'kategori' => 'C. Rumah Sakit Swasta / Klinik',
                    'tier_1' => 'Rp 5.800',
                    'tier_2' => 'Rp 7.600',
                    'tier_3' => 'Rp 10.200',
                    'tier_4' => 'Rp 13.600',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'subkelompok' => null,
                    'kode' => '3.D',
                    'kategori' => 'D. Niaga Kecil',
                    'tier_1' => 'Rp 6.000',
                    'tier_2' => 'Rp 7.900',
                    'tier_3' => 'Rp 10.300',
                    'tier_4' => 'Rp 13.800',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'subkelompok' => null,
                    'kode' => '3.E',
                    'kategori' => 'E. Niaga Menengah',
                    'tier_1' => 'Rp 6.200',
                    'tier_2' => 'Rp 8.000',
                    'tier_3' => 'Rp 10.500',
                    'tier_4' => 'Rp 14.300',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'subkelompok' => null,
                    'kode' => '3.F',
                    'kategori' => 'F. Niaga Besar',
                    'tier_1' => 'Rp 10.300',
                    'tier_2' => 'Rp 10.300',
                    'tier_3' => 'Rp 12.900',
                    'tier_4' => 'Rp 16.500',
                ],
                [
                    'no' => '4',
                    'kelompok_key' => 'kelompok_khusus',
                    'kelompok' => 'Kelompok Khusus',
                    'subkelompok' => null,
                    'kode' => '4.A',
                    'kategori' => 'A. Industri',
                    'tier_1' => 'Rp 13.000',
                    'tier_2' => 'Rp 13.000',
                    'tier_3' => 'Rp 15.700',
                    'tier_4' => 'Rp 20.000',
                ],
                [
                    'no' => '4',
                    'kelompok_key' => 'kelompok_khusus',
                    'kelompok' => 'Kelompok Khusus',
                    'subkelompok' => null,
                    'kode' => '4.B',
                    'kategori' => 'B. Pelabuhan Darat, Laut, Udara, Sungai',
                    'tier_1' => 'Rp 15.700',
                    'tier_2' => 'Rp 15.700',
                    'tier_3' => 'Rp 15.700',
                    'tier_4' => 'Rp 21.500',
                ],
                [
                    'no' => '4',
                    'kelompok_key' => 'kelompok_khusus',
                    'kelompok' => 'Kelompok Khusus',
                    'subkelompok' => null,
                    'kode' => '4.C',
                    'kategori' => 'C. Non Komersil (Domestik)',
                    'tier_1' => 'Rp 4.000',
                    'tier_2' => 'Rp 4.600',
                    'tier_3' => 'Rp 6.500',
                    'tier_4' => 'Rp 9.000',
                ],
                [
                    'no' => '4',
                    'kelompok_key' => 'kelompok_khusus',
                    'kelompok' => 'Kelompok Khusus',
                    'subkelompok' => null,
                    'kode' => '4.D',
                    'kategori' => 'D. Komersil',
                    'tier_1' => 'Rp 6.000',
                    'tier_2' => 'Rp 7.000',
                    'tier_3' => 'Rp 10.300',
                    'tier_4' => 'Rp 13.800',
                ],
            ],
            'beban_tetap' => [
                [
                    'no' => '1',
                    'kelompok_key' => 'kelompok_1',
                    'kelompok' => 'Kelompok I',
                    'biaya' => 'Rp 17.000',
                ],
                [
                    'no' => '2',
                    'kelompok_key' => 'kelompok_2',
                    'kelompok' => 'Kelompok II',
                    'biaya' => 'Rp 20.000',
                ],
                [
                    'no' => '3',
                    'kelompok_key' => 'kelompok_3',
                    'kelompok' => 'Kelompok III',
                    'biaya' => 'Rp 27.000',
                ],
                [
                    'no' => '4',
                    'kelompok_key' => 'kelompok_khusus',
                    'kelompok' => 'Kelompok Khusus',
                    'biaya' => 'Rp 27.000',
                ],
            ],
            'biaya_administrasi' => [
                [
                    'no' => '1',
                    'grup' => null,
                    'uraian' => 'Sticker barcode',
                    'biaya' => 'Rp 10.000',
                ],
                [
                    'no' => '2',
                    'grup' => null,
                    'uraian' => 'Plat Nomor Pelanggan',
                    'biaya' => 'Rp 12.000',
                ],
                [
                    'no' => '3',
                    'grup' => null,
                    'uraian' => 'Biaya Upah Angkut Bahan',
                    'biaya' => 'Rp 50.000',
                ],
                [
                    'no' => '4',
                    'grup' => null,
                    'uraian' => 'Biaya Pembuatan Rencana Pemasangan (Opname)',
                    'biaya' => 'Rp 80.000',
                ],
                [
                    'no' => '5',
                    'grup' => null,
                    'uraian' => 'Biaya Segel Meter (Hanya 1 kali persambungan)',
                    'biaya' => 'Rp 15.000',
                ],
                [
                    'no' => '6',
                    'grup' => null,
                    'uraian' => 'Biaya Balik Nama',
                    'biaya' => 'Rp 150.000',
                ],
                [
                    'no' => '7',
                    'grup' => null,
                    'uraian' => 'Biaya Penyambungan Kembali',
                    'biaya' => 'Rp 300.000',
                ],
                [
                    'no' => '8',
                    'grup' => null,
                    'uraian' => 'Biaya Terameter Air Atas Permintaan Sendiri Konsumen',
                    'biaya' => 'Rp 20.000',
                ],
                [
                    'no' => '9',
                    'grup' => 'Biaya Pendaftaran',
                    'uraian' => 'I. Kelompok I',
                    'biaya' => 'Rp 15.000',
                ],
                [
                    'no' => '9',
                    'grup' => 'Biaya Pendaftaran',
                    'uraian' => 'II. Kelompok II',
                    'biaya' => 'Rp 25.000',
                ],
                [
                    'no' => '9',
                    'grup' => 'Biaya Pendaftaran',
                    'uraian' => 'III. Kelompok III',
                    'biaya' => 'Rp 45.000',
                ],
                [
                    'no' => '9',
                    'grup' => 'Biaya Pendaftaran',
                    'uraian' => 'IV. Kelompok Khusus',
                    'biaya' => 'Rp 55.000',
                ],
            ],
            'denda_keterlambatan' => [
                [
                    'no' => '1',
                    'kelompok' => 'Kelompok I',
                    'kategori' => 'A. Sosial Umum',
                    'denda_1_bulan' => 'Rp 10.000',
                    'denda_2_bulan' => 'Rp 15.000',
                ],
                [
                    'no' => '1',
                    'kelompok' => 'Kelompok I',
                    'kategori' => 'B. Sosial Khusus',
                    'denda_1_bulan' => 'Rp 10.000',
                    'denda_2_bulan' => 'Rp 15.000',
                ],
                [
                    'no' => '2',
                    'kelompok' => 'Kelompok II',
                    'kategori' => 'A. Rumah Tangga I',
                    'denda_1_bulan' => 'Rp 15.000',
                    'denda_2_bulan' => 'Rp 20.000',
                ],
                [
                    'no' => '2',
                    'kelompok' => 'Kelompok II',
                    'kategori' => 'B. Rumah Tangga II',
                    'denda_1_bulan' => 'Rp 15.000',
                    'denda_2_bulan' => 'Rp 20.000',
                ],
                [
                    'no' => '2',
                    'kelompok' => 'Kelompok II',
                    'kategori' => 'C. Rumah Tangga III',
                    'denda_1_bulan' => 'Rp 20.000',
                    'denda_2_bulan' => 'Rp 25.000',
                ],
                [
                    'no' => '2',
                    'kelompok' => 'Kelompok II',
                    'kategori' => 'D. Rumah Tangga IV',
                    'denda_1_bulan' => 'Rp 20.000',
                    'denda_2_bulan' => 'Rp 25.000',
                ],
                [
                    'no' => '3',
                    'kelompok' => 'Kelompok III',
                    'kategori' => 'A. Perguruan Tinggi Negeri / Swasta',
                    'denda_1_bulan' => 'Rp 25.000',
                    'denda_2_bulan' => 'Rp 30.000',
                ],
                [
                    'no' => '3',
                    'kelompok' => 'Kelompok III',
                    'kategori' => 'B. Pemerintahan / Hankam / TNI / Polri / Asing / Parpol',
                    'denda_1_bulan' => 'Rp 25.000',
                    'denda_2_bulan' => 'Rp 30.000',
                ],
                [
                    'no' => '3',
                    'kelompok' => 'Kelompok III',
                    'kategori' => 'C. Rumah Sakit Swasta / Klinik',
                    'denda_1_bulan' => 'Rp 30.000',
                    'denda_2_bulan' => 'Rp 35.000',
                ],
                [
                    'no' => '3',
                    'kelompok' => 'Kelompok III',
                    'kategori' => 'D. Niaga Kecil',
                    'denda_1_bulan' => 'Rp 30.000',
                    'denda_2_bulan' => 'Rp 35.000',
                ],
                [
                    'no' => '3',
                    'kelompok' => 'Kelompok III',
                    'kategori' => 'E. Niaga Menengah',
                    'denda_1_bulan' => 'Rp 35.000',
                    'denda_2_bulan' => 'Rp 40.000',
                ],
                [
                    'no' => '3',
                    'kelompok' => 'Kelompok III',
                    'kategori' => 'F. Niaga Besar',
                    'denda_1_bulan' => 'Rp 35.000',
                    'denda_2_bulan' => 'Rp 40.000',
                ],
                [
                    'no' => '4',
                    'kelompok' => 'Kelompok Khusus',
                    'kategori' => 'A. Industri',
                    'denda_1_bulan' => 'Rp 50.000',
                    'denda_2_bulan' => 'Rp 60.000',
                ],
                [
                    'no' => '4',
                    'kelompok' => 'Kelompok Khusus',
                    'kategori' => 'B. Pelabuhan Darat, Laut, Udara, Sungai',
                    'denda_1_bulan' => 'Rp 60.000',
                    'denda_2_bulan' => 'Rp 70.000',
                ],
                [
                    'no' => '4',
                    'kelompok' => 'Kelompok Khusus',
                    'kategori' => 'C. Non Komersil (Domestik)',
                    'denda_1_bulan' => 'Rp 20.000',
                    'denda_2_bulan' => 'Rp 25.000',
                ],
                [
                    'no' => '4',
                    'kelompok' => 'Kelompok Khusus',
                    'kategori' => 'D. Komersil',
                    'denda_1_bulan' => 'Rp 30.000',
                    'denda_2_bulan' => 'Rp 35.000',
                ],
            ],
            'jadwal_pengaliran' => [
                [
                    'wilayah' => 'Wilayah Tanjungpinang',
                    'status' => 'Gangguan',
                    'keterangan' => self::tanjungpinangAdvisoryText(),
                    'diperbarui' => '16 Des 2026',
                ],
                [
                    'wilayah' => 'Wilayah Tanjung Uban',
                    'status' => 'Normal',
                    'keterangan' => 'Saat ini belum ada pemeliharaan jaringan atau jadwal giliran air; pasokan berjalan normal.',
                    'diperbarui' => '16 Des 2026',
                ],
                [
                    'wilayah' => 'Wilayah Kijang',
                    'status' => 'Normal',
                    'keterangan' => 'Saat ini belum ada gangguan distribusi; tekanan dan pengaliran air tetap stabil.',
                    'diperbarui' => '16 Des 2026',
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
            'banner' => [
                'breadcrumb' => 'Kontak',
                'judul' => 'Hubungi Perumda Air Minum Tirta Kepri',
                'deskripsi' => 'Sampaikan pengaduan gangguan pipa, permohonan sambungan baru, atau pertanyaan seputar tagihan melalui kanal layanan resmi kami.',
            ],
            'saluran' => [
                'call_center' => [
                    'value' => '+62 (0771) 21574',
                    'keterangan' => 'Respon cepat jam kerja untuk pengaduan kebocoran pipa induk dan gangguan distribusi darurat.',
                ],
                'whatsapp' => [
                    'value' => '+62 812-7018-2886',
                    'keterangan' => 'Kirim foto angka meteran atau titik lokasi gangguan pipa melalui WhatsApp resmi.',
                ],
                'email' => [
                    'value' => 'perumda@tirtakepri.co.id',
                    'keterangan' => 'Korespondensi resmi instansi, permohonan data, dan pengiriman pengaduan pelanggan.',
                ],
            ],
            'kantor_pusat' => [
                'image' => '/images/kantor.png',
                'alamat' => 'Jl. MT Haryono No. 87, Tanjungpinang, Kepulauan Riau 29122',
                'senin_kamis' => '08.00 – 15.15 WIB',
                'jumat' => '08.00 – 15.15 WIB',
                'urc' => 'Siaga 24 Jam',
            ],
            'formulir' => [
                'judul' => 'Kirim Pesan atau Laporan Gangguan',
                'deskripsi' => 'Isi data diri dan detail keperluan Anda. Tim pelayanan pelanggan akan menindaklanjuti pada jam kerja.',
                'kategori' => 'Pengaduan Gangguan / Kebocoran Pipa | Pendaftaran Pasang Baru | Informasi Tagihan & Koreksi Meter | Permohonan Informasi & Kerja Sama',
                'pesan_konfirmasi' => 'Terima kasih, pesan Anda telah diterima oleh tim layanan Tirta Kepri.',
            ],
            'cabang_section' => [
                'badge' => 'Layanan Pelanggan',
                'judul' => 'Kantor Cabang & Loket Resmi',
            ],
            'cabang' => [
                [
                    'wilayah' => 'Tanjungpinang',
                    'label' => 'Wilayah Tanjungpinang',
                    'color' => 'text-light-primary',
                    'nama' => 'Kantor Pusat',
                    'alamat' => 'Jl. MT Haryono No. 87, Tanjungpinang, Kepulauan Riau 29122.',
                    'maps_url' => 'https://maps.google.com/?cid=9360486241988937357',
                ],
                [
                    'wilayah' => 'Bintan Utara',
                    'label' => 'Wilayah Bintan Utara',
                    'color' => 'text-light-secondary',
                    'nama' => 'Kantor Cabang Tanjung Uban',
                    'alamat' => 'Jl. Bhakti Praja No. 69, Tanjung Uban, Kabupaten Bintan.',
                    'maps_url' => 'https://maps.google.com/?cid=1819219183029372005',
                ],
                [
                    'wilayah' => 'Bintan Timur',
                    'label' => 'Wilayah Bintan Timur',
                    'color' => 'text-light-secondary',
                    'nama' => 'Kantor Cabang Kijang',
                    'alamat' => 'Jl. Kolong Enam, Kijang, Kabupaten Bintan.',
                    'maps_url' => 'https://maps.google.com/?cid=5831706820487119074',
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
            'judul' => 'Percepatan Perbaikan Waduk Sei Jago Demi Ketahanan Air Bintan Utara',
            'permalink' => 'percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara',
            'isi' => "Batam, 03 Februari 2026 — Pemerintah Provinsi Kepulauan Riau melakukan audiensi strategis bersama BWS Sumatera IV Batam guna membahas revitalisasi aset Waduk Sei Jago kepada Kementerian Pekerjaan Umum.\n\nDirektur Perumda Air Minum Tirta Kepri, Ir. Abdul Kholik F, MM, menyatakan dukungan penuh agar ketahanan air baku dan kontinuitas distribusi di Bintan Utara kembali optimal.",
            'ringkasan' => 'Pemerintah Provinsi Kepulauan Riau melakukan audiensi strategis bersama BWS Sumatera IV Batam guna membahas revitalisasi aset Waduk Sei Jago untuk memperkuat ketahanan air baku di Bintan Utara.',
            'status_artikel' => 'Terbit',
            'tanggal_publikasi' => '04 Feb 2026',
            'penulis' => 'Admin Humas',
            'kategori' => ['Berita Utama (Featured)', 'Berita Perusahaan'],
            'featured_image' => '/images/berita/percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara.jpg',
        ];
    }

    /**
     * Default structured content for the Berita page header banner.
     *
     * @return array<string, mixed>
     */
    public static function beritaBanner(): array
    {
        return [
            'breadcrumb' => 'Berita & Pengumuman',
            'judul' => 'Berita & Pengumuman Resmi',
            'deskripsi' => 'Informasi terkini seputar pemeliharaan jaringan distribusi, pemantauan waduk tadah hujan, dan peningkatan layanan pelanggan Tirta Kepri.',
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
                'logo' => '/images/logo.png',
                'nama_instansi' => 'Perumda Air Minum',
                'subjudul_brand' => 'Tirta Kepri',
                'top_bar_kiri' => 'Call Center: (0771) 21574',
                'top_bar_kanan' => 'Layanan Kantor: Senin–Jumat, 08.00–15.15 WIB',
                'cta_label' => 'Simulasi Tagihan',
                'cta_url' => 'https://pusimpel.com/tarif/',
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
                    'alamat' => 'Jl. MT Haryono No. 87, Tanjungpinang, Kepulauan Riau 29122',
                    'telepon' => '(0771) 21574',
                    'peta_url' => 'https://maps.google.com/?q=Jl.+MT+Haryono+No.+87,+Tanjungpinang,+Kepulauan+Riau+29122',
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
                'tagline' => 'Budaya Bersih & Melayani',
            ],
            'sosial' => [
                'instagram' => 'https://www.instagram.com/tirtakepri',
                'facebook' => 'https://www.facebook.com/pdamtirtakepri',
                'twitter' => 'https://x.com/PDAMTirtaKepri',
            ],
            'pasang_baru_modal' => [
                'judul' => 'Pendaftaran Pasang Baru',
                'pesan' => 'Mohon maaf, saat ini ajukan pasang baru belum tersedia secara online, harap mendatangi Kantor Pusat Perumda Air Minum Tirta Kepri di Jl. M.T. Haryono Km. 3 Tanjungpinang, atau unit cabang terdekat.',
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

        if ($slug === 'beranda' && isset($merged['waduk']['items']) && is_array($merged['waduk']['items'])) {
            foreach ($merged['waduk']['items'] as $idx => $wadukItem) {
                if (isset($wadukItem['tinggi_muka_air'])) {
                    $merged['waduk']['items'][$idx]['tinggi_muka_air'] = self::formatTmaDisplay($wadukItem['tinggi_muka_air']);
                }
            }
        }

        if ($slug === 'beranda' && isset($stored['mitra']['items']) && is_array($stored['mitra']['items'])) {
            $merged['mitra']['items'] = array_values($stored['mitra']['items']);
        }

        if ($slug === 'berita' && isset($stored['kategori']) && is_array($stored['kategori'])) {
            $merged['kategori'] = array_values($stored['kategori']);
        }

        if ($slug === 'profil') {
            unset($merged['direksi']['divisi']);
            if (! isset($stored['visi_misi']['misi']) || ! is_array($stored['visi_misi']['misi']) || count($stored['visi_misi']['misi']) !== count($defaults['visi_misi']['misi'])) {
                $merged['visi_misi']['misi'] = $defaults['visi_misi']['misi'];
            } else {
                $merged['visi_misi']['misi'] = array_values($stored['visi_misi']['misi']);
            }
        }

        if ($slug === 'info-pelanggan') {
            if (! isset($stored['kanal_pembayaran']) || ! is_array($stored['kanal_pembayaran']) || count($stored['kanal_pembayaran']) !== count($defaults['kanal_pembayaran'])) {
                $merged['kanal_pembayaran'] = $defaults['kanal_pembayaran'];
            }
            if (! isset($stored['pembayaran_online']) || ! is_array($stored['pembayaran_online']) || count($stored['pembayaran_online']) !== count($defaults['pembayaran_online'])) {
                $merged['pembayaran_online'] = $defaults['pembayaran_online'];
            } else {
                $merged['pembayaran_online'] = array_values($stored['pembayaran_online']);
            }
            if (! isset($stored['tarif']) || ! is_array($stored['tarif']) || count($stored['tarif']) !== count($defaults['tarif']) || ! array_key_exists('tier_4', $stored['tarif'][0] ?? [])) {
                $merged['tarif'] = $defaults['tarif'];
            }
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

    /**
     * Format water level display without '+' prefix for non-negative values, keeping '-' when negative.
     */
    public static function formatTmaDisplay(mixed $value): string
    {
        if (is_int($value) || is_float($value)) {
            $num = (float) $value;
            $prefix = $num < 0 ? '-' : '';

            return $prefix.number_format(abs($num), 2, '.', '').' m';
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/^([+-]?)\s*(\d+(?:[.,]\d+)?)\s*(?:m)?$/i', $trimmed, $matches) === 1) {
            $num = (float) ($matches[1].str_replace(',', '.', $matches[2]));
            $prefix = $num < 0 ? '-' : '';

            return $prefix.number_format(abs($num), 2, '.', '').' m';
        }

        $withoutPlus = str_starts_with($trimmed, '+') ? ltrim(substr($trimmed, 1)) : $trimmed;

        return str_replace(',', '.', $withoutPlus);
    }

    /**
     * Parse plain or structured distribution advisory text into heading, paragraphs, and numbered items.
     *
     * @return array{heading: ?string, paragraphs: list<string>, list_title: ?string, items: list<array{number: ?string, text: string}>}
     */
    public static function parseAdvisoryContent(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($text)) ?: [];
        $heading = null;
        $paragraphs = [];
        $listTitle = null;
        $items = [];

        foreach ($lines as $rawLine) {
            $trimmed = trim($rawLine);
            if ($trimmed === '') {
                continue;
            }

            $clean = str_replace('**', '', trim((string) preg_replace('/^#+\s*/', '', $trimmed)));

            if (preg_match('/^(\d+)\.\s+(.+)$/', $clean, $itemMatch) === 1) {
                $items[] = [
                    'number' => $itemMatch[1].'.',
                    'text' => trim($itemMatch[2]),
                ];

                continue;
            }

            $normalized = rtrim($clean, ':');
            if ($heading === null && $paragraphs === [] && strcasecmp($normalized, 'PEMBERITAHUAN') === 0) {
                $heading = 'Pemberitahuan';

                continue;
            }

            if (strcasecmp($normalized, 'WILAYAH TERDAMPAK') === 0 || (str_ends_with($clean, ':') && $paragraphs !== [])) {
                $listTitle = strcasecmp($normalized, 'WILAYAH TERDAMPAK') === 0 ? 'Wilayah Terdampak' : $normalized;

                continue;
            }

            $paragraphs[] = $clean;
        }

        return [
            'heading' => $heading,
            'paragraphs' => $paragraphs,
            'list_title' => $listTitle,
            'items' => $items,
        ];
    }

    /**
     * Shared Tanjungpinang raw-water & IPA PCM supply notice text.
     */
    private static function tanjungpinangAdvisoryText(): string
    {
        return implode("\n", [
            'PEMBERITAHUAN',
            '',
            'Diberitahukan kepada seluruh pelanggan Perumda Air Minum Tirta Kepri, bahwa debit air baku di Waduk Sei Pulai mengalami penyusutan sehingga mengakibatkan produksi IPA PCM tidak optimal dan tekanan air ke pelanggan menjadi tidak maksimal.',
            '',
            'Wilayah Terdampak:',
            '1. Jl. Handjoyo Putro',
            '2. Komp. Pertamina Bt. 8',
            '3. Jl. DI Panjaitan, Gg. Putri Balkis 1, 2, 3, dan 4',
            '4. Jl. Ahmad Yani',
            '5. Jl. Kuantan',
            '6. Jl. Sei Jang',
            '7. Jl. Arief Rahman Hakim',
            '8. Jl. Gatot Subroto, Gg. Putri Ayu 1, Gg. Putri Bima',
            '9. Anggrek Merah',
            '10. Jl. MT Haryono',
            '11. Jl. Brig. Jend. Katamso',
            '12. Jl. Sultan Machmud',
            '13. Jl. Ir. Juanda',
            '14. Jl. Ir. Sutami',
            '15. Jl. R.A. Ali Haji',
            '16. Jl. Pemuda',
            '17. Perumnas Sei Jang',
        ]);
    }
}
