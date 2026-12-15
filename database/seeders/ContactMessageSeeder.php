<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Seed initial inbox messages for Tirta Kepri Control Panel.
     */
    public function run(): void
    {
        $records = [
            [
                'reference_code' => 'MSG-2026-041',
                'source' => 'kontak',
                'sender_name' => 'Hendro Saputra',
                'customer_number' => '0104-002891',
                'phone' => '0812-7045-8812',
                'category' => 'Pengaduan Gangguan / Kebocoran Pipa',
                'message' => 'Mohon pengecekan pipa distribusi di Jl. D.I. Panjaitan KM 8 (depan ruko blok B), Kec. Tanjungpinang Timur. Sejak pukul 06.30 WIB air keluar keruh dan tekanan sangat kecil.',
                'status' => 'Baru',
                'assigned_unit' => 'Tim Reaksi Cepat Distribusi',
                'admin_notes' => null,
                'created_at' => now()->subMinutes(45),
                'updated_at' => now()->subMinutes(45),
            ],
            [
                'reference_code' => 'MSG-2026-040',
                'source' => 'kontak',
                'sender_name' => 'Siti Rahmawati',
                'customer_number' => null,
                'phone' => '0852-6410-9921',
                'category' => 'Pendaftaran Pasang Baru',
                'message' => 'Saya ingin mengajukan pemasangan sambungan baru rumah tangga di Perumahan Griya Bestari Indah Blok C No. 14, Kel. Batu IX. Mohon informasi jadwal survei lokasi dan biaya resmi.',
                'status' => 'Baru',
                'assigned_unit' => 'Bagian Pelayanan Pelanggan',
                'admin_notes' => null,
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],
            [
                'reference_code' => 'MSG-2026-039',
                'source' => 'kontak',
                'sender_name' => 'Budi Santoso',
                'customer_number' => '0201-004512',
                'phone' => '0813-7211-4409',
                'category' => 'Informasi Tagihan & Koreksi Meter',
                'message' => 'Tagihan bulan Desember melonjak dua kali lipat dibanding bulan sebelumnya padahal pemakaian normal di rumah Jl. Basuki Rahmat Gang Merpati No. 5. Mohon verifikasi ulang angka meter.',
                'status' => 'Diproses',
                'assigned_unit' => 'Subbagian Hubungan Langganan',
                'admin_notes' => 'Petugas pencatat meter dijadwalkan verifikasi ulang angka stand meter pada 15 Des pukul 13.00 WIB.',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subHours(5),
            ],
            [
                'reference_code' => 'MSG-2026-038',
                'source' => 'kontak',
                'sender_name' => 'CV Mitra Karya',
                'customer_number' => null,
                'phone' => '0811-7700-318',
                'category' => 'Permohonan Informasi & Kerja Sama',
                'message' => 'Kami dari CV Mitra Karya bermaksud mengajukan permohonan audiensi terkait dukungan pasokan air bersih kawasan pergudangan di Sei Jang, Bukit Bestari.',
                'status' => 'Diproses',
                'assigned_unit' => 'Humas & Tata Usaha',
                'admin_notes' => 'Surat permohonan sudah diteruskan ke Kepala Bagian Perencanaan untuk penjadwalan audiensi.',
                'created_at' => now()->subDays(1)->subHours(4),
                'updated_at' => now()->subHours(10),
            ],
            [
                'reference_code' => 'MSG-2026-037',
                'source' => 'kontak',
                'sender_name' => 'Dewi Lestari',
                'customer_number' => '0102-001184',
                'phone' => '0819-9120-5504',
                'category' => 'Pengaduan Gangguan / Kebocoran Pipa',
                'message' => 'Terdapat rembesan air di dekat meteran depan rumah Jl. Pramuka Lorong Nuri No. 18. Mohon bantuan petugas untuk pengecekan.',
                'status' => 'Selesai',
                'assigned_unit' => 'Tim Reaksi Cepat Distribusi',
                'admin_notes' => 'Kebocoran sambungan clamp pada pipa dinas telah diperbaiki pukul 16.45 WIB dan tekanan air kembali normal.',
                'handled_at' => now()->subHours(18),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subHours(18),
            ],
        ];

        foreach ($records as $record) {
            ContactMessage::query()->updateOrCreate(
                ['reference_code' => $record['reference_code']],
                $record,
            );
        }
    }
}
