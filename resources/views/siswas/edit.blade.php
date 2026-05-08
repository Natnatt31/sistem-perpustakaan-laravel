@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')
<h3>Edit Siswa</h3>

<form action="/perpustakaan/siswa/{{ $siswa->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}" required>
    </div>
    <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control" value="{{ $siswa->nis }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <select name="kelas" class="form-select" required>
            <option value="" disabled>-- Pilih Kelas --</option>
            <option value="X" {{ old('kelas', $siswa->kelas) == 'X' ? 'selected' : '' }}>X</option>
            <option value="XI" {{ old('kelas', $siswa->kelas) == 'XI' ? 'selected' : '' }}>XI</option>
            <option value="XII" {{ old('kelas', $siswa->kelas) == 'XII' ? 'selected' : '' }}>XII</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan" class="form-select" required>
            <option value="" disabled>-- Pilih Jurusan --</option>
            <option value="RPL" {{ old('jurusan', $siswa->jurusan) == 'RPL' ? 'selected' : '' }}>RPL</option>
            <option value="TKJ" {{ old('jurusan', $siswa->jurusan) == 'TKJ' ? 'selected' : '' }}>TKJ</option>
            <option value="MM" {{ old('jurusan', $siswa->jurusan) == 'MM' ? 'selected' : '' }}>MM</option>
            <option value="AK" {{ old('jurusan', $siswa->jurusan) == 'AK' ? 'selected' : '' }}>AK</option>
            <option value="PM" {{ old('jurusan', $siswa->jurusan) == 'PM' ? 'selected' : '' }}>PM</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="/perpustakaan/siswa" class="btn btn-secondary">Kembali</a>
</form>
@endsection
