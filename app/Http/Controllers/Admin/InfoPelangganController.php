<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateInfoPelangganContentRequest;
use App\Models\LandingContent;
use App\Support\LandingContentDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class InfoPelangganController extends Controller
{
    /**
     * Display the Control Panel editor for the Info Pelanggan page.
     */
    public function edit(): View
    {
        $record = LandingContent::findBySlug('info-pelanggan');

        return view('admin.edit-info-pelanggan', [
            'content' => LandingContent::editableDataFor('info-pelanggan'),
            'recordStatus' => $record?->status ?? 'published',
            'publishedAt' => $record?->published_at,
        ]);
    }

    /**
     * Persist draft or published updates for the Info Pelanggan page.
     */
    public function update(UpdateInfoPelangganContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $existing = LandingContent::editableDataFor('info-pelanggan');

        $kanal = [];
        foreach (array_values($validated['kanal_pembayaran']) as $index => $detail) {
            $kanal[] = array_merge($existing['kanal_pembayaran'][$index] ?? [], [
                'detail' => $detail,
            ]);
        }

        $tarif = [];
        foreach (array_values($validated['tarif']) as $index => $row) {
            $tarif[] = array_merge($existing['tarif'][$index] ?? [], [
                'tier_1' => $row['tier_1'],
                'tier_2' => $row['tier_2'],
                'tier_3' => $row['tier_3'],
                'tier_4' => $row['tier_4'],
            ]);
        }

        $bebanTetap = [];
        foreach (array_values($validated['beban_tetap']) as $index => $row) {
            $bebanTetap[] = array_merge($existing['beban_tetap'][$index] ?? [], [
                'biaya' => $row['biaya'],
            ]);
        }

        $biayaAdministrasi = [];
        foreach (array_values($validated['biaya_administrasi']) as $index => $row) {
            $biayaAdministrasi[] = array_merge($existing['biaya_administrasi'][$index] ?? [], [
                'biaya' => $row['biaya'],
            ]);
        }

        $dendaKeterlambatan = [];
        foreach (array_values($validated['denda_keterlambatan']) as $index => $row) {
            $dendaKeterlambatan[] = array_merge($existing['denda_keterlambatan'][$index] ?? [], [
                'denda_1_bulan' => $row['denda_1_bulan'],
                'denda_2_bulan' => $row['denda_2_bulan'],
            ]);
        }

        $updatedDate = now()->locale('id')->translatedFormat('d M Y');
        $jadwal = [];
        foreach (array_values($validated['jadwal_pengaliran']) as $index => $item) {
            $jadwal[] = array_merge($existing['jadwal_pengaliran'][$index] ?? [], [
                'status' => $item['status'],
                'keterangan' => $item['keterangan'],
                'diperbarui' => $updatedDate,
            ]);
        }

        $pasangBaru = [];
        foreach (array_values($validated['pasang_baru']) as $index => $deskripsi) {
            $pasangBaru[] = array_merge($existing['pasang_baru'][$index] ?? [], [
                'deskripsi' => $deskripsi,
            ]);
        }

        $payload = LandingContentDefaults::mergeForSlug('info-pelanggan', [
            'cek_tagihan' => $validated['cek_tagihan'],
            'kanal_pembayaran' => $kanal,
            'pembayaran_online' => array_values($validated['pembayaran_online']),
            'tarif' => $tarif,
            'beban_tetap' => $bebanTetap,
            'biaya_administrasi' => $biayaAdministrasi,
            'denda_keterlambatan' => $dendaKeterlambatan,
            'jadwal_pengaliran' => $jadwal,
            'pasang_baru' => $pasangBaru,
        ]);

        LandingContent::saveContent('info-pelanggan', $validated['action'], $payload, $existing);

        $message = $validated['action'] === 'publish'
            ? 'Konten halaman Info Pelanggan berhasil diterbitkan ke situs publik.'
            : 'Draf perubahan Info Pelanggan tersimpan.';

        return redirect()
            ->route('admin.info-pelanggan.edit')
            ->with('status', $message);
    }
}
