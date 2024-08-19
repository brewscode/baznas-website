<?php

namespace App\Http\Requests\Admin\ZakatPayment;

use Illuminate\Foundation\Http\FormRequest;

class CancelPaymentRequest extends FormRequest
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
            'remarks'  => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'remarks.required' => 'Alasan wajib diisi',
            'remarks.string' => 'Alasan harus berupa karakter',
            'remarks.max' => 'Alasan maksimal 255 karakter',
            
        ];
    }
}
