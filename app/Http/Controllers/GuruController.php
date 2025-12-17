<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // READ
    public function read()
    {
        $data = Guru::all();
        return response()->json($data, 200);
    }

    public function show($id)
    {

        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail data guru',
            'data' => $guru
        ], 200);
    }

    // CREATE
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:gurus,nip',
            'mata_pelajaran' => 'required',
        ]);

        $guru = Guru::create($request->all());

        return response()->json([
            'message' => 'Data guru berhasil dibuat',
            'data' => $guru
        ], 201);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $guru->update($request->all());

        return response()->json([
            'message' => 'Data guru berhasil diupdate',
            'data' => $guru
        ], 200);
    }

    // DELETE
    public function delete($id)
    {
        $guru = Guru::find($id);
        if (!$guru) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $guru->delete();
        return response()->json(['message' => 'Data guru berhasil dihapus'], 200);
    }
}