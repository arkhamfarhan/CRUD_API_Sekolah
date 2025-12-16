<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // READ
    public function read()
    {
        // with('kelas') gunanya untuk menampilkan detail kelasnya (bukan cuma ID)
        // Pastikan di Model Siswa sudah ada fungsi public function kelas()
        $data = Siswa::with('kelas')->get(); 
        return response()->json($data, 200);
    }

    // CREATE
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis',
            'alamat' => 'nullable',
            // Pastikan id_kelas ada di tabel kelas kolom id_kelas
            'id_kelas' => 'required|exists:kelas,id_kelas', 
        ]);

        $siswa = Siswa::create($request->all());

        return response()->json([
            'message' => 'Data siswa berhasil dibuat',
            'data' => $siswa
        ], 201);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id); // Mencari berdasarkan id_siswa

        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Validasi jika user ingin mengubah kelas juga
        $request->validate([
            'id_kelas' => 'exists:kelas,id_kelas',
            'nis' => 'unique:siswas,nis,'.$siswa->id_siswa.',id_siswa' // Pengecualian unique untuk diri sendiri
        ]);

        $siswa->update($request->all());

        return response()->json([
            'message' => 'Data siswa berhasil diupdate',
            'data' => $siswa
        ], 200);
    }

    // DELETE
    public function delete($id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $siswa->delete();
        return response()->json(['message' => 'Data siswa berhasil dihapus'], 200);
    }
}
