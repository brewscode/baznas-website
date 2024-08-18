<?php

namespace App\Http\Requests\Admin\LandingPage;

use Illuminate\Foundation\Http\FormRequest;

class LPSettingStoreRequest extends FormRequest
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
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:255'],
            'hero_cta_button_label' => ['nullable', 'string', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'office_email' => ['nullable', 'email', 'max:50'],
            'office_phone' => ['nullable', 'string', 'max:15'],
            'url_facebook' => ['nullable', 'string', 'max:255'],
            'url_instagram' => ['nullable', 'string', 'max:255'],
            'url_whatsapp' => ['nullable', 'string', 'max:255'],
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'label.required' => 'Label menu wajib diisi',
    //         'label.string' => 'Label menu harus berupa karakter',
    //         'label.max' => 'Label menu maksimal 255 karakter',
    //         'url.nullable' => 'Url tidak wajib diisi',
    //         'url.string' => 'Url harus berupa karakter',
    //         'url.max' => 'Url maksimal 255 karakter',
    //         'parent_id.nullable' => 'Induk menu tidak wajib diisi',
    //         'parent_id.exists' => 'Induk menu tidak ditemukan dalam list menu',
    //     ];
    // }
}
