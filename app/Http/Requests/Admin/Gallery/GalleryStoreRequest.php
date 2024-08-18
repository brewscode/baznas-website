<?php

namespace App\Http\Requests\Admin\Gallery;

use Illuminate\Foundation\Http\FormRequest;

class GalleryStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'cover_image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa karakter',
            'name.max' => 'Nama maksimal 255 karakter',
            'cover_image.required' => 'Gambar thumbnail wajib diisi',
            'cover_image.image' => 'Gambar thumbnail harus berupa file gambar',
            'cover_image.mimes' => 'Format gambar thumbnail berupa jpg,jpeg,png,webp',
            'cover_image.max' => 'Gambar thumbnail maksimal 2mb',
        ];
    }
}
