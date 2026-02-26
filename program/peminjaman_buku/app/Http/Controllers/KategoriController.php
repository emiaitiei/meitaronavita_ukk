<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriRequest;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar kategori
     */
    public function index()
    {
        $kategori = Kategori::withCount('buku')->paginate(10);
        return view('kategori.daftar', compact('kategori'));
    }

    /**
     * Tampilkan form tambah kategori
     */
    public function create()
    {
        return view('kategori.form');
    }

    /**
     * Simpan kategori baru
     */
    public function store(KategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()->route('kategori.daftar')
            ->with('sukses', 'Kategori berhasil ditambahkan');
    }

    /**
     * Tampilkan detail kategori
     */
    public function show(Kategori $kategori)
    {
        return view('kategori.detail', compact('kategori'));
    }

    /**
     * Tampilkan form edit kategori
     */
    public function edit(Kategori $kategori)
    {
        return view('kategori.form', compact('kategori'));
    }

    /**
     * Update kategori
     */
    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('kategori.daftar')
            ->with('sukses', 'Kategori berhasil diperbarui');
    }

    /**
     * Hapus kategori
     */
    public function destroy(Kategori $kategori)
    {
        if ($kategori->buku()->count() > 0) {
            return back()->with('peringatan', 'Kategori tidak dapat dihapus karena masih memiliki buku');
        }

        $kategori->delete();

        return redirect()->route('kategori.daftar')
            ->with('sukses', 'Kategori berhasil dihapus');
    }
}
