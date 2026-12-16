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
        $bidangInput = $this->input('direksi.bidang', []);
        $isStructuredBidang = is_array($bidangInput) && is_array(collect($bidangInput)->first());

        $unitsInput = $this->input('infrastruktur.units', []);
        $isStructuredUnits = is_array($unitsInput) && is_array(collect($unitsInput)->first());

        $rules = [
            'action' => ['required', 'in:draft,publish'],
            'banner' => ['nullable', 'array'],
            'banner.breadcrumb' => ['nullable', 'string', 'max:80'],
            'banner.judul' => ['nullable', 'string', 'max:200'],
            'banner.deskripsi' => ['nullable', 'string', 'max:500'],
            'identitas' => ['required', 'array'],
            'identitas.badge' => ['nullable', 'string', 'max:80'],
            'identitas.judul' => ['required', 'string', 'max:200'],
            'identitas.deskripsi' => ['required', 'string', 'max:1000'],
            'identitas.deskripsi_sekunder' => ['nullable', 'string', 'max:1000'],
            'identitas.tahun_berdiri' => ['required', 'string', 'max:20'],
            'identitas.tahun_berdiri_label' => ['nullable', 'string', 'max:60'],
            'identitas.pelanggan_aktif' => ['required', 'string', 'max:40'],
            'identitas.pelanggan_aktif_label' => ['nullable', 'string', 'max:60'],
            'identitas.kapasitas_produksi' => ['required', 'string', 'max:40'],
            'identitas.kapasitas_produksi_label' => ['nullable', 'string', 'max:60'],
            'identitas_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'visi_misi' => ['required', 'array'],
            'visi_misi.section_badge' => ['nullable', 'string', 'max:80'],
            'visi_misi.section_judul' => ['nullable', 'string', 'max:160'],
            'visi_misi.visi' => ['required', 'string', 'max:600'],
            'visi_misi.misi' => ['required', 'array', 'size:7'],
            'visi_misi.misi.*' => ['required', 'string', 'max:350'],
            'direksi' => ['required', 'array'],
            'direksi.section_badge' => ['nullable', 'string', 'max:80'],
            'direksi.section_judul' => ['nullable', 'string', 'max:160'],
            'direksi.nama' => ['required', 'string', 'max:120'],
            'direksi.kutipan' => ['required', 'string', 'max:600'],
            'direksi.bidang' => ['required', 'array', 'size:6'],
            'direksi.bidang.*' => $isStructuredBidang
                ? ['required', 'array:nama,deskripsi']
                : ['required', 'string', 'max:120'],
            'direksi_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'infrastruktur' => ['required', 'array'],
            'infrastruktur.section_badge' => ['nullable', 'string', 'max:80'],
            'infrastruktur.section_judul' => ['nullable', 'string', 'max:160'],
            'infrastruktur.units' => ['required', 'array', 'size:4'],
            'infrastruktur.units.*' => $isStructuredUnits
                ? ['required', 'array:kategori,nama,deskripsi']
                : ['required', 'string', 'max:120'],
            'infrastruktur.wilayah_layanan' => ['required', 'string', 'max:250'],
        ];

        if ($isStructuredBidang) {
            $rules['direksi.bidang.*.nama'] = ['required', 'string', 'max:120'];
            $rules['direksi.bidang.*.deskripsi'] = ['required', 'string', 'max:400'];
        }

        if ($isStructuredUnits) {
            $rules['infrastruktur.units.*.kategori'] = ['required', 'string', 'max:80'];
            $rules['infrastruktur.units.*.nama'] = ['required', 'string', 'max:120'];
            $rules['infrastruktur.units.*.deskripsi'] = ['required', 'string', 'max:400'];
        }

        return $rules;
    }
}
