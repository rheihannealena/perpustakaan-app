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
        $bukus = Buku::with('kategori')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data buku',
            'data'    => $bukus,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kd_buku'      => 'required|string|max:15|unique:buku,kd_buku',
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'kd_kategori'  => 'required|string|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($validator->validated());
        $buku->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data'    => $buku,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul_buku'   => 'sometimes|required|string|max:150',
            'tahun_terbit' => 'sometimes|required|integer|min:1900|max:' . date('Y'),
            'kd_kategori'  => 'sometimes|required|string|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $buku->update($validator->validated());
        $buku->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diperbarui',
            'data'    => $buku,
        ], 200);
    }

    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil dihapus',
        ], 200);
    }
}