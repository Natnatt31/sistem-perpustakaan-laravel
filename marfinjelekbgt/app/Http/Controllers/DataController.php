<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('data', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('data-create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'fakultas' => 'required',
            'jurusan' => 'required',
            'ipk' => 'required|numeric|min:0|max:4',
        ]);

        Mahasiswa::create($request->all());

        return redirect('/data')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('data-show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('data-edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'fakultas' => 'required',
            'jurusan' => 'required',
            'ipk' => 'required|numeric|min:0|max:4',
        ]);

        $mahasiswa->update($request->all());

        return redirect('/data')->with('success', 'Mahasiswa berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        try {
            $nama = $mahasiswa->nama; // Store name before deletion for message
            $mahasiswa->delete();

            return redirect('/data')->with('success', "Mahasiswa {$nama} berhasil dihapus");
        } catch (\Exception $e) {
            return redirect('/data')->with('error', 'Terjadi kesalahan saat menghapus mahasiswa');
        }
    }
}
