<?php

namespace App\Http\Requests\ZakatPayment;

use App\Models\ZakatPayment;
use App\Rules\IndonesianPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class ZakatPaymentStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'zakat_type_id' => ['required', 'exists:zakat_types,id'],
            'person_title' => ['required', 'string', 'max:10', 'in:' . implode(',', array_keys(ZakatPayment::personTitles()))],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone'  => ['required', 'string', 'max:15', new IndonesianPhoneNumber],
            'amount'  => ['required', 'numeric'],
            'bank_id' => ['required', 'exists:bank_lists,id'],
            'proof' => ['required', 'file', 'mimes:png,jpg,jpeg,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'zakat_type_id.required' => 'Jenis zakat wajib diisi',
            'zakat_type_id.exists' => 'Jenis zakat tidak ditemukan dalam list jenis zakat',
            'person_title.required' => 'Gelar wajib diisi',
            'person_title.string' => 'Gelar harus berupa karakter',
            'person_title.max' => 'Gelar maksimal 10 karakter',
            'person_title.in' => 'Gelar tidak ada dalam pilihan',
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa karakter',
            'name.max' => 'Nama maksimal 100 karakter',
            'email.nullable' => 'Email tidak wajib diisi',
            'email.email' => 'Email harus berupa karakter',
            'email.max' => 'Email maksimal 100 karakter',
            'phone.required' => 'Telepon wajib diisi',
            'phone.string' => 'Telepon harus berupa karakter',
            'phone.max' => 'Telepon maksimal 15 karakter',
            'phone.phone_number' => 'Format telepon tidak valid. Harap gunakan format 628xxxxxxxxxx.',
            'amount.required' => 'Nilai zakat wajib diisi',
            'amount.numeric' => 'Nilai zakat harus berupa angka',
            'bank_id.required' => 'Bank wajib diisi',
            'bank_id.exists' => 'Bank tidak ditemukan dalam pilihan bank',
            'proof.required' => 'Bukti transfer wajib diisi',
            'proof.file' => 'Bukti transfer harus berupa file atau gambar',
            'proof.mimes' => 'Format bukti transfer berupa png,jpg,jpeg,pdf',
            'proof.max' => 'Bukti transfer maksimal 2mb',
        ];
    }
}
