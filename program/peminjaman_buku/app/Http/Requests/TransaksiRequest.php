<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class TransaksiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'siswa'),
            ],
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'nullable|date|before_or_equal:today',
            'tanggal_kembali_rencanakan' => 'nullable|date',
            'tanggal_kembali_aktual' => 'nullable|date',
            'status' => 'nullable|in:dipinjam,dikembalikan,hilang',
            'denda' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            'durasi_peminjaman_hari' => 'nullable|numeric|min:1|max:30',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'Siswa harus dipilih',
            'user_id.exists' => 'Siswa tidak ditemukan',
            'buku_id.required' => 'Buku harus dipilih',
            'buku_id.exists' => 'Buku tidak ditemukan',
            'tanggal_pinjam.required' => 'Tanggal pinjam harus diisi',
            'tanggal_pinjam.date' => 'Format tanggal pinjam tidak valid',
            'tanggal_pinjam.before_or_equal' => 'Tanggal pinjam tidak boleh di masa depan',
            'tanggal_kembali_rencanakan.required' => 'Tanggal kembali rencana harus diisi',
            'tanggal_kembali_rencanakan.date' => 'Format tanggal kembali rencana tidak valid',
            'tanggal_kembali_rencanakan.after' => 'Tanggal kembali rencana harus setelah tanggal pinjam',
            'tanggal_kembali_aktual.date' => 'Format tanggal kembali aktual tidak valid',
            'tanggal_kembali_aktual.after_or_equal' => 'Tanggal kembali aktual harus setelah atau sama dengan tanggal pinjam',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
            'denda.numeric' => 'Denda harus berupa angka',
            'denda.min' => 'Denda tidak boleh negatif',
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'Siswa',
            'buku_id' => 'Buku',
            'tanggal_pinjam' => 'Tanggal pinjam',
            'tanggal_kembali_rencanakan' => 'Tanggal kembali rencana',
            'tanggal_kembali_aktual' => 'Tanggal kembali aktual',
            'status' => 'Status',
            'denda' => 'Denda',
            'catatan' => 'Catatan',
            'durasi_peminjaman_hari' => 'Durasi peminjaman',
        ];
    }
}
