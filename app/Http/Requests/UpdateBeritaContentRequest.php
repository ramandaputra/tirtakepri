<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBeritaContentRequest extends FormRequest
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
            'judul' => ['required', 'string', 'max:250'],
            'slug' => ['nullable', 'string', 'max:220'],
            'isi' => ['required', 'string', 'max:10000'],
            'ringkasan' => ['required', 'string', 'max:600'],
            'status_artikel' => ['required', Rule::in(Article::STATUSES)],
            'tanggal_publikasi' => ['required', 'string', 'max:80'],
            'penulis' => ['required', 'string', 'max:80'],
            'kategori' => ['nullable', 'array'],
            'kategori.*' => ['required', 'string', Rule::in(Article::CATEGORY_OPTIONS)],
            'is_featured' => ['nullable', 'boolean'],
            'featured_image_url' => ['nullable', 'string', 'max:600'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
