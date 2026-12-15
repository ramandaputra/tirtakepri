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
        return [
            'action' => ['required', 'in:draft,publish'],
            'cek_tagihan' => ['required', 'array'],
            'cek_tagihan.periode' => ['required', 'string', 'max:80'],
            'cek_tagihan.batas_bayar' => ['required', 'string', 'max:120'],
            'cek_tagihan.contoh_id' => ['required', 'string', 'max:40'],
            'kanal_pembayaran' => ['required', 'array', 'size:3'],
            'kanal_pembayaran.*' => ['required', 'string', 'max:250'],
            'tarif' => ['required', 'array', 'size:5'],
            'tarif.*.tier_1' => ['required', 'string', 'max:30'],
            'tarif.*.tier_2' => ['required', 'string', 'max:30'],
            'tarif.*.tier_3' => ['required', 'string', 'max:30'],
            'jadwal_pengaliran' => ['required', 'array', 'size:3'],
            'jadwal_pengaliran.*.status' => ['required', 'in:Pemeliharaan,Normal,Bergilir'],
            'jadwal_pengaliran.*.keterangan' => ['required', 'string', 'max:400'],
            'pasang_baru' => ['required', 'array', 'size:4'],
            'pasang_baru.*' => ['required', 'string', 'max:250'],
        ];
    }
}
