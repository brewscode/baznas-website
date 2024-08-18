<?php

namespace App\Http\Requests\Admin\BankList;

use Illuminate\Foundation\Http\FormRequest;

class BankListUpdateRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:10'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa karakter',
            'name.max' => 'Nama maksimal 255 karakter',
            'code.required' => 'Kode wajib diisi',
            'code.string' => 'Kode harus berupa karakter',
            'code.max' => 'Kode maksimal 10 karakter',
            'account_number.required' => 'No rekening wajib diisi',
            'account_number.string' => 'No rekening harus berupa karakter',
            'account_number.max' => 'No rekening maksimal 50 karakter',
            'account_name.required' => 'Pemilik rekening wajib diisi',
            'account_name.string' => 'Pemilik rekening harus berupa karakter',
            'account_name.max' => 'Pemilik rekening maksimal 50 karakter',
            'image.nullable' => 'Logo tidak wajib diisi',
            'image.image' => 'Logo harus berupa file gambar',
            'image.mimes' => 'Format logo berupa jpg,jpeg,png,webp',
            'image.max' => 'Logo maksimal 2mb',
        ];
    }
}
