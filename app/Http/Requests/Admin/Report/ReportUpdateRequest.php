<?php

namespace App\Http\Requests\Admin\Report;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;

class ReportUpdateRequest extends FormRequest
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
            'type' => ['required', 'string', 'max:50', 'in:' . implode(',', array_keys(Report::types()))],
            'date' => ['required', 'date'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa karakter',
            'name.max' => 'Nama maksimal 255 karakter',
            'type.required' => 'Jenis wajib diisi',
            'type.string' => 'Jenis harus berupa karakter',
            'type.max' => 'Jenis maksimal 50 karakter',
            'type.in' => 'Jenis tidak ada dalam list',
            'date.required' => 'Tanggal wajib diisi',
            'date.date' => 'Format tanggal salah',
            'file.nullable' => 'Dokumen tidak wajib diisi',
            'file.file' => 'Dokumen harus berupa file file',
            'file.mimes' => 'Format dokumen berupa pdf',
            'file.max' => 'Dokumen maksimal 2mb',
        ];
    }
}
