<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // READ - Tampilkan semua data
    public function index(Request $request)
    {
        $query = Buku::with('kategori');
        
        // Filter berdasarkan Rak
        if ($request->has('filter_rak') && $request->filter_rak != '') {
            $query->where('rak', $request->filter_rak);
        }

        $bukus = $query->get();
        
        $viewType = $request->query('view', 'list');
        $bukusPerRak = [];
        if ($viewType === 'rak') {
            $bukusPerRak = $bukus->groupBy('rak')->sortKeys();
        }

        // Ambil daftar rak unik untuk dropdown filter
        $daftarRak = Buku::whereNotNull('rak')->distinct()->pluck('rak')->sort();

        return view('bukus.index', compact('bukus', 'viewType', 'bukusPerRak', 'daftarRak'));
    }

    // CREATE - Form tambah data
    public function create()
    {
        $kategoris = Kategori::all();
        return view('bukus.add', compact('kategoris'));
    }

    // CREATE - Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun_terbit' => 'required|integer',
            'kategori_id' => 'required',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();
        $kategori = Kategori::find($request->kategori_id);
        $data['rak'] = $kategori ? $kategori->rak : null;

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/covers', $filename);
            $data['cover'] = $filename;
        }

        Buku::create($data);
        return redirect('/perpustakaan/buku')->with('success', 'Data buku berhasil ditambahkan!');
    }

    // UPDATE - Form edit data
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategoris = Kategori::all();
        return view('bukus.edit', compact('buku', 'kategoris'));
    }

    // UPDATE - Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun_terbit' => 'required|integer',
            'kategori_id' => 'required',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buku = Buku::findOrFail($id);
        
        $data = $request->all();
        $kategori = Kategori::find($request->kategori_id);
        $data['rak'] = $kategori ? $kategori->rak : null;
        
        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::delete('public/covers/'.$buku->cover);
            }
            $file = $request->file('cover');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/covers', $filename);
            $data['cover'] = $filename;
        } elseif ($request->has('hapus_cover')) {
            if ($buku->cover) {
                Storage::delete('public/covers/'.$buku->cover);
            }
            $data['cover'] = null;
        }
        
        $buku->update($data);
        return redirect('/perpustakaan/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    // DELETE - Hapus data
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->cover) {
            Storage::delete('public/covers/'.$buku->cover);
        }
        $buku->delete();
        return redirect('/perpustakaan/buku')->with('success', 'Data buku berhasil dihapus!');
    }
}
