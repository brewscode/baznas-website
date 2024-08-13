<?php

namespace App\Http\Requests\Admin\Post;

use Illuminate\Foundation\Http\FormRequest;

class PostUpdateRequest extends FormRequest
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
            'meta_title' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'body' => ['required', 'string'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['required_with:categories', 'exists:categories,id'],
            'tags' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi',
            'title.string' => 'Judul harus berupa karakter',
            'title.max' => 'Judul maksimal 255 karakter',
            'meta_title.nullable' => 'Judul meta tidak wajib diisi',
            'meta_title.string' => 'Judul meta harus berupa karakter',
            'meta_title.max' => 'Judul meta maksimal 255 karakter',
            'thumbnail.nullable' => 'Gambar thumbnail tidak wajib diisi',
            'thumbnail.image' => 'Gambar thumbnail harus berupa file gambar',
            'thumbnail.mimes' => 'Format gambar thumbnail berupa jpg,jpeg,png,webp',
            'thumbnail.max' => 'Gambar thumbnail maksimal 2mb',
            'body.required' => 'Konten wajib diisi',
            'body.string' => 'Konten harus berupa karakter',
            'categories.required' => 'Kategori wajib diisi',
            'categories.min' => 'Pilih minimal 1 kategori artikel',
            'categories.*.exists' => 'Kategori tidak ada dalam list kategori',
            'tags.nullable' => 'Tag tidak wajib diisi',
            'tags.string' => 'Tag harus berupa karakter',
            'tags.max' => 'Tag maksimal 100 karakter',
            'is_active.nullable' => 'Ceklist aktif tidak wajib diisi',
            'is_active.boolean' => 'Ceklist aktif harus bernilai benar atau salah',
        ];
    }
}
