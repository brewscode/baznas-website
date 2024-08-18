<?php

namespace App\Http\Requests\Admin\SocialLink;

use Illuminate\Foundation\Http\FormRequest;

class SocialLinkStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi',
            'title.string' => 'Judul harus berupa karakter',
            'title.max' => 'Judul maksimal 255 karakter',
            'url.required' => 'Url tidak wajib diisi',
            'url.string' => 'Url harus berupa karakter',
            'url.max' => 'Url maksimal 255 karakter',
            'icon.nullable' => 'Url tidak wajib diisi',
            'icon.string' => 'Url harus berupa karakter',
            'icon.max' => 'Url maksimal 255 karakter',
        ];
    }
}
