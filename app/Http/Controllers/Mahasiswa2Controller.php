<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Tampil semua mahasiswa
    public function index()
    {
        return response()->json(Mahasiswa::all());
    }

    // Tampil mahasiswa per id
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) return response()->json(['message' => 'Not found'], 404);
        return response()->json($mahasiswa);
    }

    // Simpan mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas',
            'jurusan' => 'required',
        ]);

        $mahasiswa = Mahasiswa::create($request->all());
        return response()->json($mahasiswa, 201);
    }

    // Update mahasiswa
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) return response()->json(['message' => 'Not found'], 404);

        $mahasiswa->update($request->all());
        return response()->json($mahasiswa);
    }

    // Hapus mahasiswa
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) return response()->json(['message' => 'Not found'], 404);

        $mahasiswa->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
