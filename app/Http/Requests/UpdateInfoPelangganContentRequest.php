<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInfoPelangganContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $pasangBaruInput = $this->input('pasang_baru', []);
        $isStructuredPasangBaru = is_array($pasangBaruInput) && is_array(collect($pasangBaruInput)->first());

        $rules = [
            'action' => ['required', 'in:draft,publish'],
            'banner' => ['nullable', 'array'],
            'banner.breadcrumb' => ['nullable', 'string', 'max:80'],
            'banner.judul' => ['nullable', 'string', 'max:200'],
            'banner.deskripsi' => ['nullable', 'string', 'max:500'],
            'cek_tagihan' => ['required', 'array'],
            'cek_tagihan.periode' => ['required', 'string', 'max:80'],
            'cek_tagihan.batas_bayar' => ['required', 'string', 'max:120'],
            'cek_tagihan.contoh_id' => ['required', 'string', 'max:40'],
            'tarif_section' => ['nullable', 'array'],
            'tarif_section.badge' => ['nullable', 'string', 'max:80'],
            'tarif_section.judul' => ['nullable', 'string', 'max:200'],
            'tarif_section.deskripsi' => ['nullable', 'string', 'max:500'],
            'jadwal_section' => ['nullable', 'array'],
            'jadwal_section.badge' => ['nullable', 'string', 'max:80'],
            'jadwal_section.judul' => ['nullable', 'string', 'max:200'],
            'pasang_baru_section' => ['nullable', 'array'],
            'pasang_baru_section.badge' => ['nullable', 'string', 'max:80'],
            'pasang_baru_section.judul' => ['nullable', 'string', 'max:200'],
            'pasang_baru_section.cta_label' => ['nullable', 'string', 'max:80'],
            'kanal_pembayaran' => ['required', 'array', 'size:7'],
            'kanal_pembayaran.*' => ['required', 'string', 'max:250'],
            'pembayaran_online' => ['required', 'array', 'size:11'],
            'pembayaran_online.*' => ['required', 'string', 'max:80'],
            'tarif' => ['required', 'array', 'size:19'],
            'tarif.*.tier_1' => ['required', 'string', 'max:30'],
            'tarif.*.tier_2' => ['required', 'string', 'max:30'],
            'tarif.*.tier_3' => ['required', 'string', 'max:30'],
            'tarif.*.tier_4' => ['required', 'string', 'max:30'],
            'beban_tetap' => ['required', 'array', 'size:4'],
            'beban_tetap.*.biaya' => ['required', 'string', 'max:30'],
            'biaya_administrasi' => ['required', 'array', 'size:12'],
            'biaya_administrasi.*.biaya' => ['required', 'string', 'max:30'],
            'denda_keterlambatan' => ['required', 'array', 'size:16'],
            'denda_keterlambatan.*.denda_1_bulan' => ['required', 'string', 'max:30'],
            'denda_keterlambatan.*.denda_2_bulan' => ['required', 'string', 'max:30'],
            'jadwal_pengaliran' => ['required', 'array', 'size:3'],
            'jadwal_pengaliran.*.wilayah' => ['nullable', 'string', 'max:120'],
            'jadwal_pengaliran.*.status' => ['required', 'in:Pemeliharaan,Gangguan,Normal,Bergilir'],
            'jadwal_pengaliran.*.keterangan' => ['required', 'string', 'max:2500'],
            'jadwal_pengaliran.*.diperbarui' => ['nullable', 'string', 'max:60'],
            'pasang_baru' => ['required', 'array', 'size:4'],
            'pasang_baru.*' => $isStructuredPasangBaru
                ? ['required', 'array']
                : ['required', 'string', 'max:250'],
        ];

        if ($isStructuredPasangBaru) {
            $rules['pasang_baru.*.tahap'] = ['nullable', 'string', 'max:60'];
            $rules['pasang_baru.*.judul'] = ['required', 'string', 'max:120'];
            $rules['pasang_baru.*.deskripsi'] = ['required', 'string', 'max:250'];
        }

        return $rules;
    }
}
