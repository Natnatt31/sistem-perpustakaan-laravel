<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // READ - Tampilkan semua data
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // CREATE - Form tambah data
    public function create()
    {
        return view('users.add');
    }

    // CREATE - Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        
        return redirect('/perpustakaan/users')->with('success', 'User berhasil ditambahkan!');
    }

    // UPDATE - Form edit data
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // UPDATE - Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required',
        ]);

        $user = User::findOrFail($id);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];
        
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return redirect('/perpustakaan/users')->with('success', 'User berhasil diperbarui!');
    }

    // DELETE - Hapus data
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('/perpustakaan/users')->with('success', 'User berhasil dihapus!');
    }
}
