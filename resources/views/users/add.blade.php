@extends('layouts.admin')

@section('title', 'Tambah User')

@section('content')
<h3>Tambah User</h3>

<form action="/perpustakaan/users" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/perpustakaan/users" class="btn btn-secondary">Kembali</a>
</form>
@endsection
