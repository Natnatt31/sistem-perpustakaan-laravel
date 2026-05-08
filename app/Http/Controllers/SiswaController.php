<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // READ - Tampilkan semua data
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswas.index', compact('siswas'));
    }

    // CREATE - Form tambah data
    public function create()
    {
        return view('siswas.add');
    }

    // CREATE - Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas',
            'kelas' => 'required',
            'jurusan' => 'required',
        ]);

        Siswa::create($request->all());
        return redirect('/perpustakaan/siswa')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // UPDATE - Form edit data
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswas.edit', compact('siswa'));
    }

    // UPDATE - Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $id,
            'kelas' => 'required',
            'jurusan' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());
        return redirect('/perpustakaan/siswa')->with('success', 'Data siswa berhasil diperbarui!');
    }

    // DELETE - Hapus data
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect('/perpustakaan/siswa')->with('success', 'Data siswa berhasil dihapus!');
    }
}
