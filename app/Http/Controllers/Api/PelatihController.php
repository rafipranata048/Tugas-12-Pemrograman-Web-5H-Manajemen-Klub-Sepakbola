<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use Illuminate\Http\Request;

class PelatihController extends Controller
{
    // Menampilkan semua data pelatih
    public function index()
    {
        $pelatih = Pelatih::with('klub')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data pelatih berhasil ditampilkan',
            'data' => $pelatih
        ], 200);
    }

    // Menambahkan data pelatih
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_klub' => 'required|exists:klubs,id_klub',
            'nama_pelatih' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'kewarganegaraan' => 'required|string|max:100'
        ]);

        $pelatih = Pelatih::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pelatih berhasil ditambahkan',
            'data' => $pelatih
        ], 201);
    }

    // Menampilkan detail pelatih
    public function show($id)
    {
        $pelatih = Pelatih::with('klub')->find($id);

        if (!$pelatih) {
            return response()->json([
                'success' => false,
                'message' => 'Pelatih tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pelatih
        ], 200);
    }

    // Mengubah data pelatih
    public function update(Request $request, $id)
    {
        $pelatih = Pelatih::find($id);

        if (!$pelatih) {
            return response()->json([
                'success' => false,
                'message' => 'Pelatih tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'id_klub' => 'required|exists:klubs,id_klub',
            'nama_pelatih' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'kewarganegaraan' => 'required|string|max:100'
        ]);

        $pelatih->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pelatih berhasil diperbarui',
            'data' => $pelatih
        ], 200);
    }

    // Menghapus data pelatih
    public function destroy($id)
    {
        $pelatih = Pelatih::find($id);

        if (!$pelatih) {
            return response()->json([
                'success' => false,
                'message' => 'Pelatih tidak ditemukan'
            ], 404);
        }

        $pelatih->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pelatih berhasil dihapus'
        ], 200);
    }
}
