@extends('layouts.admin')

@section('title', 'Tambah Siswa')

@section('content')
<h3>Tambah Siswa</h3>

<form action="/perpustakaan/siswa" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <select name="kelas" class="form-select" required>
            <option value="" disabled selected>-- Pilih Kelas --</option>
            <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>X</option>
            <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>XI</option>
            <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>XII</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan" class="form-select" required>
            <option value="" disabled selected>-- Pilih Jurusan --</option>
            <option value="RPL" {{ old('jurusan') == 'RPL' ? 'selected' : '' }}>RPL</option>
            <option value="TKJ" {{ old('jurusan') == 'TKJ' ? 'selected' : '' }}>TKJ</option>
            <option value="MM" {{ old('jurusan') == 'MM' ? 'selected' : '' }}>MM</option>
            <option value="AK" {{ old('jurusan') == 'AK' ? 'selected' : '' }}>AK</option>
            <option value="PM" {{ old('jurusan') == 'PM' ? 'selected' : '' }}>PM</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/perpustakaan/siswa" class="btn btn-secondary">Kembali</a>
</form>
@endsection
