<?php

namespace App\Http\Requests\Admin\Zakat;

use Illuminate\Foundation\Http\FormRequest;

class ZakatStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:50'],
            'parent_id' => ['nullable', 'exists:zakat_types,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama jenis zakat wajib diisi',
            'name.string' => 'Nama jenis zakat harus berupa karakter',
            'name.max' => 'Nama jenis zakat maksimal 50 karakter',
            'parent_id.nullable' => 'Induk jenis zakat tidak wajib diisi',
            'parent_id.exists' => 'Induk jenis zakat tidak ditemukan dalam list jenis zakat',
        ];
    }
}
