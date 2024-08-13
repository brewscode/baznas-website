<?php

namespace App\Http\Requests\Admin\User;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:50', 'unique:users,email'],
            'password' => ['required', 'string', 'max:50'],
            'role' => ['required', 'exists:roles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama pengguna wajib diisi',
            'name.string' => 'Nama pengguna adalah karakter',
            'name.max' => 'Maksimal nama pengguna 50 karakter',
            'email.required' => 'Alamat email wajib diisi',
            'email.string' => 'Alamat email adalah karakter',
            'email.max' => 'Maksimal alamat email 50 karakter',
            'email.unique' => 'Alamat email sudah digunakan',
            'password.required' => 'Password wajib diisi',
            'password.string' => 'Password adalah karakter',
            'password.max' => 'Maksimal password 50 karakter',
            'role.required' => 'Role wajib diisi',
            'role.exists' => 'Role tidak ditemukan',
        ];
    }
}
