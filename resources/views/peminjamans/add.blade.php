@extends('layouts.admin')

@section('title', 'Tambah Peminjaman')

@section('content')
<style>
    .form-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0px 18px 40px rgba(112, 144, 176, 0.12);
        padding: 30px;
        max-width: 680px;
    }
    .form-card h4 {
        font-weight: 700;
        margin-bottom: 24px;
        color: var(--text-main);
    }
    .form-label { font-weight: 600; color: #A3AED0; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1.5px solid #E9EDF7;
        padding: 10px 14px;
        color: #2B3674;
        font-size: 14px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #4318FF;
        box-shadow: 0 0 0 3px rgba(67,24,255,0.08);
    }
    .btn-simpan {
        background: #4318FF;
        color: #fff;
        border: none;
        padding: 11px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
    }
    .btn-simpan:hover { background: #3311cc; }
    .btn-batal {
        background: #F4F7FE;
        color: #A3AED0;
        border: none;
        padding: 11px 22px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        margin-left: 8px;
    }
    .info-banner {
        background: #EEF2FF;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13px;
        color: #4318FF;
        margin-bottom: 20px;
    }
</style>

<div class="form-card">
    <h4>📝 Tambah Peminjaman Buku</h4>

    <div class="info-banner">
        <i class="bi bi-info-circle-fill"></i>
        Tenggat pengembalian dihitung otomatis dari Tanggal Pinjam + Durasi.
        Denda keterlambatan: <strong>Rp 5.000 / hari</strong>.
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius: 10px;">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="/perpustakaan/peminjaman" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Siswa</label>
            <select name="siswa_id" class="form-select" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                <option value="{{ $siswa->id }}">{{ $siswa->nama }} - {{ $siswa->nis }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Buku</label>
            <select name="buku_id" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($bukus as $buku)
                <option value="{{ $buku->id }}">{{ $buku->judul }} (Stok: {{ $buku->stok }})</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Durasi Pinjam (hari)</label>
                <select name="durasi_pinjam" class="form-select" required>
                    <option value="3">3 Hari</option>
                    <option value="7" selected>7 Hari</option>
                    <option value="14">14 Hari</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="dipinjam">Dipinjam</option>
            </select>
        </div>

        <div class="d-flex align-items-center">
            <button type="submit" class="btn-simpan">Simpan</button>
            <a href="/perpustakaan/peminjaman" class="btn-batal">Kembali</a>
        </div>
    </form>
</div>

@endsection
