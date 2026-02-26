<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukuRequest;
use App\Models\Buku;
use App\Models\Kategori;

class BukuController extends Controller
{
    /**
     * Tampilkan daftar buku
     */
    public function index()
    {
        $buku = Buku::with('kategori')->paginate(10);
        return view('buku.daftar', compact('buku'));
    }

    /**
     * Tampilkan form tambah buku
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('buku.form', compact('kategori'));
    }

    /**
     * Simpan buku baru
     */
    public function store(BukuRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.daftar')
            ->with('sukses', 'Buku berhasil ditambahkan');
    }

    /**
     * Tampilkan detail buku
     */
    public function show(Buku $buku)
    {
        return view('buku.detail', compact('buku'));
    }

    /**
     * Tampilkan form edit buku
     */
    public function edit(Buku $buku)
    {
        $kategori = Kategori::all();
        return view('buku.form', compact('buku', 'kategori'));
    }

    /**
     * Update buku
     */
    public function update(BukuRequest $request, Buku $buku)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.daftar')
            ->with('sukses', 'Buku berhasil diperbarui');
    }

    /**
     * Hapus buku
     */
    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.daftar')
            ->with('sukses', 'Buku berhasil dihapus');
    }

    /**
     * Tampilkan katalog buku untuk siswa
     */
    public function katalog()
    {
        $bukus = Buku::with('kategori')->paginate(12);
        $kategoris = Kategori::all();
        return view('buku.katalog', compact('bukus', 'kategoris'));
    }

    /**
     * Cari buku di katalog
     */
    public function cari()
    {
        $bukus = Buku::with('kategori')->paginate(12);
        $kategoris = Kategori::all();
        return view('buku.katalog', compact('bukus', 'kategoris'));
    }
}
