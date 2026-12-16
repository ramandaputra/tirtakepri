<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBerandaContentRequest extends FormRequest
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
            'hero' => ['required', 'array'],
            'hero.badge' => ['required', 'string', 'max:100'],
            'hero.headline' => ['required', 'string', 'max:200'],
            'hero.subheadline' => ['required', 'string', 'max:500'],
            'hero.cta_1' => ['required', 'string', 'max:80'],
            'hero.cta_2' => ['required', 'string', 'max:80'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'quick_services' => ['required', 'array', 'size:4'],
            'quick_services.*.title' => ['required', 'string', 'max:80'],
            'quick_services.*.description' => ['required', 'string', 'max:250'],
            'info_pelanggan' => ['required', 'array'],
            'info_pelanggan.badge' => ['nullable', 'string', 'max:80'],
            'info_pelanggan.judul' => ['nullable', 'string', 'max:200'],
            'info_pelanggan.deskripsi' => ['nullable', 'string', 'max:500'],
            'info_pelanggan.gangguan_judul' => ['nullable', 'string', 'max:160'],
            'info_pelanggan.gangguan_subjudul' => ['nullable', 'string', 'max:240'],
            'info_pelanggan.periode' => ['required', 'string', 'max:60'],
            'info_pelanggan.advisories' => ['required', 'array', 'size:3'],
            'info_pelanggan.advisories.*.wilayah' => ['required', 'string', 'max:120'],
            'info_pelanggan.advisories.*.status' => ['required', 'in:Pemeliharaan,Gangguan,Normal,Info'],
            'info_pelanggan.advisories.*.keterangan' => ['required', 'string', 'max:2500'],
            'profil' => ['required', 'array'],
            'profil.badge' => ['nullable', 'string', 'max:80'],
            'profil.judul' => ['required', 'string', 'max:200'],
            'profil.isi' => ['required', 'string', 'max:1000'],
            'profil.isi_sekunder' => ['nullable', 'string', 'max:1000'],
            'profil.metrics_judul' => ['nullable', 'string', 'max:200'],
            'profil_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'profil.metrics' => ['required', 'array', 'size:3'],
            'profil.metrics.*.value' => ['required', 'string', 'max:40'],
            'profil.metrics.*.label' => ['required', 'string', 'max:80'],
            'waduk' => ['required', 'array'],
            'waduk.badge' => ['nullable', 'string', 'max:100'],
            'waduk.judul' => ['required', 'string', 'max:200'],
            'waduk.deskripsi' => ['required', 'string', 'max:500'],
            'waduk.items' => ['required', 'array', 'size:4'],
            'waduk.items.*.nama' => ['required', 'string', 'max:100'],
            'waduk.items.*.lokasi' => ['nullable', 'string', 'max:120'],
            'waduk.items.*.tinggi_muka_air' => ['required', 'string', 'max:40'],
            'waduk.items.*.status' => ['required', 'in:Normal,Siaga,Kritis'],
            'waduk_images' => ['nullable', 'array'],
            'waduk_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'mitra' => ['nullable', 'array'],
            'mitra.badge' => ['nullable', 'string', 'max:100'],
            'mitra.judul' => ['nullable', 'string', 'max:160'],
            'mitra.deskripsi' => ['nullable', 'string', 'max:500'],
            'mitra.has_items' => ['nullable', 'in:1'],
            'mitra.items' => ['nullable', 'array'],
            'mitra.items.*.nama' => ['required', 'string', 'max:120'],
            'mitra.items.*.existing_image' => ['nullable', 'string', 'max:500'],
            'mitra_images' => ['nullable', 'array'],
            'mitra_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'berita_section' => ['nullable', 'array'],
            'berita_section.badge' => ['nullable', 'string', 'max:80'],
            'berita_section.judul' => ['nullable', 'string', 'max:200'],
            'berita_section.cta_label' => ['nullable', 'string', 'max:80'],
            'kontak_section' => ['nullable', 'array'],
            'kontak_section.badge' => ['nullable', 'string', 'max:80'],
            'kontak_section.judul' => ['nullable', 'string', 'max:200'],
            'kontak_section.deskripsi' => ['nullable', 'string', 'max:500'],
            'kontak_section.form_judul' => ['nullable', 'string', 'max:160'],
        ];
    }
}
