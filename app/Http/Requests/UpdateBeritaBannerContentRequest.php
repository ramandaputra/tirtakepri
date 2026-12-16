<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBeritaBannerContentRequest extends FormRequest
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
            'banner' => ['required', 'array'],
            'banner.breadcrumb' => ['required', 'string', 'max:80'],
            'banner.judul' => ['required', 'string', 'max:200'],
            'banner.deskripsi' => ['required', 'string', 'max:500'],
        ];
    }
}
