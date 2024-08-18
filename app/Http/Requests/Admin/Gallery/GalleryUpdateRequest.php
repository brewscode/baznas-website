<?php

namespace App\Http\Requests\Admin\Gallery;

use Illuminate\Foundation\Http\FormRequest;

class GalleryUpdateRequest extends FormRequest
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
            'cover_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'image' => ['nullable', 'array'],
            'image.*' => ['required_with:image', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa karakter',
            'name.max' => 'Nama maksimal 255 karakter',
            'cover_image.nullable' => 'Gambar thumbnail tidak wajib diisi',
            'cover_image.image' => 'Gambar thumbnail harus berupa file gambar',
            'cover_image.mimes' => 'Format gambar thumbnail berupa jpg,jpeg,png,webp',
            'cover_image.max' => 'Gambar thumbnail maksimal 2mb',
            'image.nullable' => 'Foto tidak wajib diisi',
            'image.array' => 'Foto bisa lebih dari 1',
            'image.*.required_with' => 'Foto wajib diisi',
            'image.*.image' => 'Foto harus berupa file gambar',
            'image.*.mimes' => 'Format foto berupa jpg,jpeg,png,webp',
            'image.*.max' => 'Ukuran foto maksimal 2mb',
        ];
    }
}
