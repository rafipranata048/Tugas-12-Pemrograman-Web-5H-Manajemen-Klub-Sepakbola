<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Klub;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KlubController extends Controller
{
    // Menampilkan semua data klub
    public function index()
    {
        $klub = Klub::all();

        return response()->json([
            'success' => true,
            'message' => 'Data klub berhasil ditampilkan',
            'data' => $klub
        ], 200);
    }

    // Menambahkan data klub
    public function store(Request $request)
    {
    $validated = $request->validate([
        'nama_klub' => 'required|string|max:255',
        'kota' => 'required|string|max:255',
        'stadion' => 'required|string|max:255',
        'tahun_berdiri' => 'required|integer|min:1800|max:2100',
        'deskripsi' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('foto')) {
        $validated['foto'] = $request->file('foto')->store('foto-klub', 'public');
    }

    $klub = Klub::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Klub berhasil ditambahkan',
        'data' => $klub
    ], 201);
    }

    // Menampilkan detail klub
    public function show($id)
    {
        $klub = Klub::find($id);

        if (!$klub) {
            return response()->json([
                'success' => false,
                'message' => 'Klub tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $klub
        ], 200);
    }

    // Mengubah data klub
  // Mengubah data klub
public function update(Request $request, $id)
{
    $klub = Klub::find($id);

    if (!$klub) {
        return response()->json([
            'success' => false,
            'message' => 'Klub tidak ditemukan'
        ], 404);
    }

    $validated = $request->validate([
        'nama_klub' => 'required|string|max:255',
        'kota' => 'required|string|max:255',
        'stadion' => 'required|string|max:255',
        'tahun_berdiri' => 'required|integer|min:1800|max:2100',
        'deskripsi' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('foto')) {

        // Menghapus foto lama jika tersedia
        if ($klub->foto) {
            Storage::disk('public')->delete($klub->foto);
        }

        // Menyimpan foto baru
        $validated['foto'] = $request->file('foto')->store('foto-klub', 'public');
    }

    $klub->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Klub berhasil diperbarui',
        'data' => $klub
    ], 200);
}

    // Menghapus data klub
   // Menghapus data klub
public function destroy($id)
{
    $klub = Klub::find($id);

    if (!$klub) {
        return response()->json([
            'success' => false,
            'message' => 'Klub tidak ditemukan'
        ], 404);
    }

    // Menghapus foto dari Storage jika tersedia
    if ($klub->foto) {
        Storage::disk('public')->delete($klub->foto);
    }

    // Menghapus data klub dari database
    $klub->delete();

    return response()->json([
        'success' => true,
        'message' => 'Klub berhasil dihapus'
    ], 200);
}
}
