<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class DaftarRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'no_induk' => 'required|string|unique:users,no_induk',
            'password' => ['required', Password::min(6)->mixedCase()->numbers()],
            'password_confirmation' => 'required|same:password',
            'g-recaptcha-response' => 'required',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap harus diisi',
            'name.max' => 'Nama lengkap maksimal 255 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'no_induk.required' => 'Nomor induk harus diisi',
            'no_induk.unique' => 'Nomor induk sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
            'password.required' => 'Sandi harus diisi',
            'password.min' => 'Sandi minimal 6 karakter',
            'password.mixed_case' => 'Sandi harus mengandung huruf besar dan kecil',
            'password.numbers' => 'Sandi harus mengandung angka',
            'password_confirmation.required' => 'Konfirmasi sandi harus diisi',
            'password_confirmation.same' => 'Konfirmasi sandi tidak sesuai dengan sandi',
            'g-recaptcha-response.required' => 'Silakan verifikasi reCAPTCHA',
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'email' => 'Email',
            'no_induk' => 'Nomor induk',
            'role' => 'Role',
            'password' => 'Sandi',
            'password_confirmation' => 'Konfirmasi sandi',
        ];
    }
}
