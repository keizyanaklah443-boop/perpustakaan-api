<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->get();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_buku'      => 'required|string|max:10|unique:buku,kd_buku',
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:2099',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:2099',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->only(['judul_buku', 'tahun_terbit', 'kd_kategori']));

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}