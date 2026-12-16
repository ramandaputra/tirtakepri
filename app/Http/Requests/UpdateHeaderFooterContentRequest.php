<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHeaderFooterContentRequest extends FormRequest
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
            'logo_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'header' => ['required', 'array'],
            'header.nama_instansi' => ['required', 'string', 'max:100'],
            'header.subjudul_brand' => ['required', 'string', 'max:80'],
            'header.top_bar_kiri' => ['required', 'string', 'max:100'],
            'header.top_bar_kanan' => ['required', 'string', 'max:120'],
            'header.cta_label' => ['required', 'string', 'max:50'],
            'header.cta_url' => ['nullable', 'string', 'max:300'],
            'navbar' => ['required', 'array', 'size:5'],
            'navbar.*.label' => ['required', 'string', 'max:50'],
            'navbar.*.visible' => ['nullable', 'boolean'],
            'footer' => ['required', 'array'],
            'footer.deskripsi' => ['required', 'string', 'max:400'],
            'footer.kantor' => ['required', 'array'],
            'footer.kantor.alamat' => ['required', 'string', 'max:250'],
            'footer.kantor.telepon' => ['required', 'string', 'max:40'],
            'footer.kantor.peta_url' => ['required', 'url', 'max:300'],
            'footer.navigasi' => ['required', 'array', 'size:5'],
            'footer.navigasi.*.label' => ['required', 'string', 'max:80'],
            'footer.navigasi.*.tautan' => ['required', 'string', 'max:180'],
            'footer.layanan' => ['required', 'array', 'size:4'],
            'footer.layanan.*.label' => ['required', 'string', 'max:80'],
            'footer.layanan.*.tautan' => ['required', 'string', 'max:180'],
            'footer.hak_cipta' => ['required', 'string', 'max:200'],
            'footer.tagline' => ['nullable', 'string', 'max:120'],
            'sosial' => ['nullable', 'array'],
            'sosial.instagram' => ['nullable', 'url', 'max:300'],
            'sosial.facebook' => ['nullable', 'url', 'max:300'],
            'sosial.twitter' => ['nullable', 'url', 'max:300'],
            'pasang_baru_modal' => ['nullable', 'array'],
            'pasang_baru_modal.judul' => ['nullable', 'string', 'max:120'],
            'pasang_baru_modal.pesan' => ['nullable', 'string', 'max:600'],
        ];
    }
}
