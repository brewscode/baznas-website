<?php

namespace App\Http\Requests\Admin\Category;

use Illuminate\Foundation\Http\FormRequest;

class CategoryStoreRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:50'],
            'meta_title' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi',
            'title.string' => 'Judul harus berupa karakter',
            'title.max' => 'Judul maksimal 50 karakter',
            'meta_title.nullable' => 'Judul meta tidak wajib diisi',
            'meta_title.string' => 'Judul meta harus berupa karakter',
            'meta_title.max' => 'Judul meta maksimal 100 karakter',
            'is_active.nullable' => 'Ceklist aktif tidak wajib diisi',
            'is_active.boolean' => 'Ceklist aktif harus bernilai benar atau salah',
        ];
    }
}
