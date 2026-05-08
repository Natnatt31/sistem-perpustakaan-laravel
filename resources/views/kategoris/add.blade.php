@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<h3>Tambah Kategori</h3>

<form action="/perpustakaan/kategori" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3" required></textarea>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/perpustakaan/kategori" class="btn btn-secondary">Kembali</a>
</form>
@endsection
