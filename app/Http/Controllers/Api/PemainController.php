<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemain;
use Illuminate\Http\Request;

class PemainController extends Controller
{
    // Menampilkan semua data pemain
    public function index()
    {
        $pemain = Pemain::with('klub')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data pemain berhasil ditampilkan',
            'data' => $pemain
        ], 200);
    }

    // Menambahkan data pemain
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_klub' => 'required|exists:klubs,id_klub',
            'nama_pemain' => 'required|string|max:255',
            'posisi' => 'required|string|max:100',
            'kewarganegaraan' => 'required|string|max:100',
            'nomor_punggung' => 'required|integer|min:1|max:99'
        ]);

        $pemain = Pemain::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pemain berhasil ditambahkan',
            'data' => $pemain
        ], 201);
    }

    // Menampilkan detail pemain
    public function show($id)
    {
        $pemain = Pemain::with('klub')->find($id);

        if (!$pemain) {
            return response()->json([
                'success' => false,
                'message' => 'Pemain tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pemain
        ], 200);
    }

    // Mengubah data pemain
    public function update(Request $request, $id)
    {
        $pemain = Pemain::find($id);

        if (!$pemain) {
            return response()->json([
                'success' => false,
                'message' => 'Pemain tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'id_klub' => 'required|exists:klubs,id_klub',
            'nama_pemain' => 'required|string|max:255',
            'posisi' => 'required|string|max:100',
            'kewarganegaraan' => 'required|string|max:100',
            'nomor_punggung' => 'required|integer|min:1|max:99'
        ]);

        $pemain->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pemain berhasil diperbarui',
            'data' => $pemain
        ], 200);
    }

    // Menghapus data pemain
    public function destroy($id)
    {
        $pemain = Pemain::find($id);

        if (!$pemain) {
            return response()->json([
                'success' => false,
                'message' => 'Pemain tidak ditemukan'
            ], 404);
        }

        $pemain->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pemain berhasil dihapus'
        ], 200);
    }
}
