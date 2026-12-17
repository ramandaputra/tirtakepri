<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKontakContentRequest extends FormRequest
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
            'banner' => ['nullable', 'array'],
            'banner.breadcrumb' => ['nullable', 'string', 'max:80'],
            'banner.judul' => ['nullable', 'string', 'max:200'],
            'banner.deskripsi' => ['nullable', 'string', 'max:500'],
            'saluran' => ['required', 'array'],
            'saluran.call_center' => ['required', 'array'],
            'saluran.call_center.value' => ['required', 'string', 'max:40'],
            'saluran.call_center.keterangan' => ['required', 'string', 'max:300'],
            'saluran.whatsapp' => ['required', 'array'],
            'saluran.whatsapp.value' => ['required', 'string', 'max:40'],
            'saluran.whatsapp.keterangan' => ['required', 'string', 'max:300'],
            'saluran.email' => ['required', 'array'],
            'saluran.email.value' => ['required', 'email', 'max:120'],
            'saluran.email.keterangan' => ['required', 'string', 'max:300'],
            'kantor_pusat' => ['required', 'array'],
            'kantor_pusat.alamat' => ['required', 'string', 'max:250'],
            'kantor_pusat.senin_kamis' => ['required', 'string', 'max:60'],
            'kantor_pusat.jumat' => ['required', 'string', 'max:60'],
            'kantor_pusat.urc' => ['required', 'string', 'max:60'],
            'kantor_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'formulir' => ['nullable', 'array'],
            'formulir.judul' => ['nullable', 'string', 'max:150'],
            'formulir.deskripsi' => ['nullable', 'string', 'max:500'],
            'formulir.kategori' => ['nullable', 'string', 'max:500'],
            'formulir.pesan_konfirmasi' => ['nullable', 'string', 'max:300'],
            'cabang_section' => ['nullable', 'array'],
            'cabang_section.badge' => ['nullable', 'string', 'max:80'],
            'cabang_section.judul' => ['nullable', 'string', 'max:160'],
            'cabang' => ['required', 'array', 'size:3'],
            'cabang.*.wilayah' => ['nullable', 'string', 'max:80'],
            'cabang.*.label' => ['nullable', 'string', 'max:80'],
            'cabang.*.nama' => ['required', 'string', 'max:120'],
            'cabang.*.alamat' => ['required', 'string', 'max:250'],
            'cabang.*.maps_url' => ['nullable', 'url', 'max:300'],
        ];
    }
}
