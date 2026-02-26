<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Admin dan Superadmin dapat mengelola user
        return Auth::check() && in_array(Auth::user()->role, ['admin', 'superadmin']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'no_induk' => 'required|string|unique:users,no_induk,' . $userId,
            'role' => 'required|in:admin,petugas,siswa,superadmin',
            'kelas' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'no_telepon' => 'nullable|string|max:20',
            'password' => $this->isMethod('post') 
                ? ['required', Password::min(6)->mixedCase()->numbers()]
                : ['nullable', Password::min(6)->mixedCase()->numbers()],
            'password_confirmation' => $this->isMethod('post') 
                ? 'required|same:password'
                : 'nullable|same:password',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap harus diisi',
            'name.string' => 'Nama harus berupa teks',
            'name.max' => 'Nama lengkap maksimal 255 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'no_induk.required' => 'Nomor induk harus diisi',
            'no_induk.string' => 'Nomor induk harus berupa teks',
            'no_induk.unique' => 'Nomor induk sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid (admin, petugas, siswa, superadmin)',
            'kelas.string' => 'Kelas harus berupa teks',
            'kelas.max' => 'Kelas maksimal 255 karakter',
            'alamat.string' => 'Alamat harus berupa teks',
            'alamat.max' => 'Alamat maksimal 500 karakter',
            'no_telepon.string' => 'Nomor telepon harus berupa teks',
            'no_telepon.max' => 'Nomor telepon maksimal 20 karakter',
            'password.required' => 'Sandi harus diisi',
            'password.min' => 'Sandi minimal 6 karakter',
            'password.mixed_case' => 'Sandi harus mengandung huruf kecil dan besar',
            'password.numbers' => 'Sandi harus mengandung angka',
            'password_confirmation.required' => 'Konfirmasi sandi harus diisi',
            'password_confirmation.same' => 'Konfirmasi sandi tidak sesuai',
        ];
    }
}
