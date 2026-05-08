<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // READ - Tampilkan semua data
    public function index()
    {
        $kategoris = Kategori::with('bukus')->withCount('bukus')->get();

        $semuaRak = range('A', 'Z');
        $rakTerpakai = Kategori::whereNotNull('rak')->pluck('rak')->toArray();
        $rakTersedia = array_diff($semuaRak, $rakTerpakai);

        return view('kategoris.index', compact('kategoris', 'rakTerpakai', 'rakTersedia'));
    }

    // CREATE - Form tambah data
    public function create()
    {
        return view('kategoris.add');
    }

    // CREATE - Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'keterangan' => 'required',
        ]);

        Kategori::create($request->all());
        return redirect('/perpustakaan/kategori')->with('success', 'Data kategori berhasil ditambahkan!');
    }

    // UPDATE - Form edit data
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategoris.edit', compact('kategori'));
    }

    // UPDATE - Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'keterangan' => 'required',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());
        return redirect('/perpustakaan/kategori')->with('success', 'Data kategori berhasil diperbarui!');
    }

    // DELETE - Hapus data
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return redirect('/perpustakaan/kategori')->with('success', 'Data kategori berhasil dihapus!');
    }

    public function updateRak(Request $request, $id)
    {
        $request->validate([
            'rak' => 'required|string|max:1|regex:/^[A-Z]$/'
        ]);

        $rakBaru = $request->rak;

        // Cek apakah rak sudah dipakai kategori lain
        $existing = Kategori::where('rak', $rakBaru)->where('id', '!=', $id)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Rak sudah digunakan oleh kategori lain. Gunakan fitur Tukar Rak.');
        }

        $kategori = Kategori::findOrFail($id);
        $kategori->update(['rak' => $rakBaru]);

        // Update semua buku di kategori ini
        \App\Models\Buku::where('kategori_id', $id)->update(['rak' => $rakBaru]);

        return redirect()->back()->with('success', 'Rak berhasil diperbarui!');
    }

    public function swapRak(Request $request)
    {
        $request->validate([
            'kategori_1' => 'required|exists:kategoris,id',
            'kategori_2' => 'required|exists:kategoris,id|different:kategori_1',
        ]);

        $kat1 = Kategori::findOrFail($request->kategori_1);
        $kat2 = Kategori::findOrFail($request->kategori_2);

        $rak1 = $kat1->rak;
        $rak2 = $kat2->rak;

        // Kosongkan sementara agar tidak constraint unique error (jika db level unique)
        $kat1->update(['rak' => null]);
        $kat2->update(['rak' => null]);

        $kat1->update(['rak' => $rak2]);
        $kat2->update(['rak' => $rak1]);

        \App\Models\Buku::where('kategori_id', $kat1->id)->update(['rak' => $kat1->rak]);
        \App\Models\Buku::where('kategori_id', $kat2->id)->update(['rak' => $kat2->rak]);

        return redirect()->back()->with('success', 'Rak berhasil ditukar!');
    }

    public function getRakInfo($id)
    {
        $kategori = Kategori::findOrFail($id);
        return response()->json(['rak' => $kategori->rak]);
    }
}
