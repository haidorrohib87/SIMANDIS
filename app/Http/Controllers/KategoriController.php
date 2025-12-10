<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        // Mengambil data terbaru dengan paginasi
        $kategoris = Kategori::latest()->paginate(10);
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
        ]);

        Kategori::create($request->all());

        // Pastikan route 'kategori.index' ada di web.php
        return redirect()->route('arsip.kategori.index')
                         ->with('success', 'Kategori berhasil ditambahkan.');
    } 

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            // ignore ID saat ini agar tidak dianggap duplikat dengan dirinya sendiri
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id,
        ]);

        $kategori->update($request->all());

        return redirect()->route('arsip.kategori.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Cek relasi sebelum menghapus (Bagus!)
        if ($kategori->arsips()->count() > 0) {
             return back()->with('error', 'Gagal hapus! Kategori ini sedang dipakai oleh data ');
        }

        $kategori->delete();

        return redirect()->route('arsip.kategori.index')
                         ->with('success', 'Kategori berhasil dihapus.');
    }
}