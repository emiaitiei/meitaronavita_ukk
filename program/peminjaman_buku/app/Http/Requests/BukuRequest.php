<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BukuRequest extends FormRequest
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
        $bukuId = $this->route('buku') ? $this->route('buku')->id : null;

        return [
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'isbn' => 'required|string|unique:buku,isbn,' . $bukuId,
            'tahun_terbit' => 'required|numeric|min:1900|max:' . date('Y'),
            'kategori_id' => 'required|exists:kategori,id',
            'stok' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul buku harus diisi',
            'judul.max' => 'Judul buku maksimal 255 karakter',
            'pengarang.required' => 'Nama pengarang harus diisi',
            'pengarang.max' => 'Nama pengarang maksimal 255 karakter',
            'penerbit.required' => 'Nama penerbit harus diisi',
            'penerbit.max' => 'Nama penerbit maksimal 255 karakter',
            'isbn.required' => 'ISBN harus diisi',
            'isbn.unique' => 'ISBN sudah ada dalam sistem',
            'tahun_terbit.required' => 'Tahun terbit harus diisi',
            'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka',
            'tahun_terbit.min' => 'Tahun terbit tidak boleh kurang dari 1900',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh lebih dari tahun ini',
            'kategori_id.required' => 'Kategori harus dipilih',
            'kategori_id.exists' => 'Kategori tidak ditemukan',
            'stok.required' => 'Stok buku harus diisi',
            'stok.numeric' => 'Stok buku harus berupa angka',
            'stok.min' => 'Stok buku tidak boleh negatif',
            'cover.image' => 'Cover harus berupa gambar',
            'cover.mimes' => 'Format cover harus JPEG, PNG, JPG, atau GIF',
            'cover.max' => 'Ukuran cover maksimal 2 MB',
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'judul' => 'Judul buku',
            'pengarang' => 'Pengarang',
            'penerbit' => 'Penerbit',
            'isbn' => 'ISBN',
            'tahun_terbit' => 'Tahun terbit',
            'kategori_id' => 'Kategori',
            'stok' => 'Stok',
            'deskripsi' => 'Deskripsi',
            'cover' => 'Cover',
        ];
    }
}
