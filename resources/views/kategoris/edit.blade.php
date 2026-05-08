@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<h3>Edit Kategori</h3>

<form action="/perpustakaan/kategori/{{ $kategori->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="{{ $kategori->nama_kategori }}" required>
    </div>
    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3" required>{{ $kategori->keterangan }}</textarea>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="/perpustakaan/kategori" class="btn btn-secondary">Kembali</a>
</form>
@endsection
