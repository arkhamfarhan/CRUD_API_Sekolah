<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function read()
    {
        $data = Kelas::all();
        return response()->json($data, 200);
    }

    public function show($id)
    {

        $kelas = Kelas::find($id);

        // Cek kalau datanya gak ada
        if (!$kelas) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail data kelas',
            'data' => $kelas
        ], 200);
    }

    // CREATE
    public function create(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'wali_kelas' => 'required',
        ]);

        $kelas = Kelas::create($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil dibuat',
            'data' => $kelas
        ], 201);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        // Karena di Model sudah set primaryKey = 'id_kelas', find($id) otomatis cari id_kelas
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kelas->update($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil diupdate',
            'data' => $kelas
        ], 200);
    }

    // DELETE
    public function delete($id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $kelas->delete();
        return response()->json(['message' => 'Data kelas berhasil dihapus'], 200);
    }
}
