<?php

namespace App\Http\Requests\Admin\Menu;

use Illuminate\Foundation\Http\FormRequest;

class MenuStoreRequest extends FormRequest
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
            'label' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Label menu wajib diisi',
            'label.string' => 'Label menu harus berupa karakter',
            'label.max' => 'Label menu maksimal 255 karakter',
            'url.nullable' => 'Url tidak wajib diisi',
            'url.string' => 'Url harus berupa karakter',
            'url.max' => 'Url maksimal 255 karakter',
            'parent_id.nullable' => 'Induk menu tidak wajib diisi',
            'parent_id.exists' => 'Induk menu tidak ditemukan dalam list menu',
        ];
    }
}
