<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan dashboard mahasiswa
     */
    public function dashboard()
    {
        $mahasiswas = Mahasiswa::all();
        return view('dashboard', compact('mahasiswas'));
    }

    /**
     * Tampilkan form edit mahasiswa
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Simpan data mahasiswa dari dashboard
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'nim'     => 'required|string|unique:mahasiswas,nim',
            'jurusan' => 'required|string|max:255',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    /**
     * Update data mahasiswa
     */
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nama'    => 'required|string|max:255',
            'nim'     => 'required|string|unique:mahasiswas,nim,' . $id,
            'jurusan' => 'required|string|max:255',
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Data mahasiswa berhasil diperbarui');
    }

    /**
     * Hapus data mahasiswa
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('dashboard')
                         ->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
