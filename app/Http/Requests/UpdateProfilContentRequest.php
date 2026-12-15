<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilContentRequest extends FormRequest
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
            'identitas' => ['required', 'array'],
            'identitas.judul' => ['required', 'string', 'max:200'],
            'identitas.deskripsi' => ['required', 'string', 'max:1000'],
            'identitas.tahun_berdiri' => ['required', 'string', 'max:20'],
            'identitas.pelanggan_aktif' => ['required', 'string', 'max:40'],
            'identitas.kapasitas_produksi' => ['required', 'string', 'max:40'],
            'identitas_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'visi_misi' => ['required', 'array'],
            'visi_misi.visi' => ['required', 'string', 'max:600'],
            'visi_misi.misi' => ['required', 'array', 'size:4'],
            'visi_misi.misi.*' => ['required', 'string', 'max:350'],
            'direksi' => ['required', 'array'],
            'direksi.nama' => ['required', 'string', 'max:120'],
            'direksi.kutipan' => ['required', 'string', 'max:600'],
            'direksi.bidang' => ['required', 'array', 'size:6'],
            'direksi.bidang.*' => ['required', 'string', 'max:120'],
            'direksi_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'infrastruktur' => ['required', 'array'],
            'infrastruktur.units' => ['required', 'array', 'size:4'],
            'infrastruktur.units.*' => ['required', 'string', 'max:120'],
            'infrastruktur.wilayah_layanan' => ['required', 'string', 'max:250'],
        ];
    }
}
