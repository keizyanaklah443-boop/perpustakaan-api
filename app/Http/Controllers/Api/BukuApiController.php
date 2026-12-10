<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    public function index()
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Daftar data buku berhasil diambil',
            'data'    => $buku,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kd_buku'      => 'required|string|max:10|unique:buku,kd_buku',
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|integer',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($request->all());

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data'    => $buku,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|integer',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $buku->update($request->only(['judul_buku', 'tahun_terbit', 'kd_kategori']));

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diperbarui',
            'data'    => $buku,
        ], 200);
    }

    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil dihapus',
        ], 200);
    }
}