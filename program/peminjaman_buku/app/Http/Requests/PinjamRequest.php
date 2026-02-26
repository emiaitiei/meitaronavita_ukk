<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class PinjamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'siswa';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'buku_id' => 'required|exists:buku,id',
            'durasi_peminjaman_hari' => 'nullable|numeric|min:1|max:30',
            'catatan' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'buku_id.required' => 'Buku harus dipilih',
            'buku_id.exists' => 'Buku tidak ditemukan',
            'durasi_peminjaman_hari.min' => 'Durasi minimal 1 hari',
            'durasi_peminjaman_hari.max' => 'Durasi maksimal 30 hari',
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'buku_id' => 'Buku',
            'durasi_peminjaman_hari' => 'Durasi peminjaman',
            'catatan' => 'Catatan',
        ];
    }
}
