@extends('layouts.admin')

@section('title', 'Edit Peminjaman')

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
    .alert-telat {
        background: #FFE5E5;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13px;
        color: #E31A1A;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .info-banner {
        background: #EEF2FF;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13px;
        color: #4318FF;
        margin-bottom: 20px;
    }
    .denda-preview {
        background: #F4F7FE;
        border-radius: 12px;
        padding: 16px;
        margin-top: 18px;
    }
    .denda-preview .label { font-size: 12px; color: #A3AED0; font-weight: 600; text-transform: uppercase; }
    .denda-preview .value { font-size: 22px; font-weight: 700; color: #E31A1A; }
</style>

@php
    $today   = \Carbon\Carbon::today();
    $tenggat = $peminjaman->tenggat_kembali ? \Carbon\Carbon::parse($peminjaman->tenggat_kembali) : null;
    $isTelat = $peminjaman->status == 'dipinjam' && $tenggat && $today->greaterThan($tenggat);
    $hariTelat = $isTelat ? $today->diffInDays($tenggat) : 0;
    $estimasiDenda = $hariTelat * \App\Models\Peminjaman::DENDA_PER_HARI;
@endphp

<div class="form-card">
    <h4>✏️ Edit Peminjaman</h4>

    @if($isTelat)
        <div class="alert-telat">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Peminjaman ini sudah <strong>{{ $hariTelat }} hari terlambat!</strong>
            Estimasi denda saat ini: <strong>Rp {{ number_format($estimasiDenda, 0, ',', '.') }}</strong>
        </div>
    @else
        <div class="info-banner">
            <i class="bi bi-info-circle-fill"></i>
            Tenggat kembali otomatis dihitung dari Tanggal Pinjam + Durasi.
            Denda keterlambatan: <strong>Rp 5.000 / hari</strong>.
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius: 10px;">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="/perpustakaan/peminjaman/{{ $peminjaman->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Siswa</label>
            <select name="siswa_id" class="form-select" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                <option value="{{ $siswa->id }}" {{ $peminjaman->siswa_id == $siswa->id ? 'selected' : '' }}>
                    {{ $siswa->nama }} - {{ $siswa->nis }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Buku</label>
            <select name="buku_id" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($bukus as $buku)
                <option value="{{ $buku->id }}" {{ $peminjaman->buku_id == $buku->id ? 'selected' : '' }}>
                    {{ $buku->judul }} (Stok: {{ $buku->stok }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control"
                    value="{{ $peminjaman->tanggal_pinjam }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Durasi Pinjam (hari)</label>
                <select name="durasi_pinjam" class="form-select" required>
                    <option value="3"  {{ ($peminjaman->durasi_pinjam ?? 7) == 3  ? 'selected' : '' }}>3 Hari</option>
                    <option value="7"  {{ ($peminjaman->durasi_pinjam ?? 7) == 7  ? 'selected' : '' }}>7 Hari</option>
                    <option value="14" {{ ($peminjaman->durasi_pinjam ?? 7) == 14 ? 'selected' : '' }}>14 Hari</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Kembali (isi jika sudah dikembalikan)</label>
            <input type="date" name="tanggal_kembali" class="form-control"
                value="{{ $peminjaman->tanggal_kembali }}">
        </div>

        <div class="mb-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="dipinjam"    {{ $peminjaman->status == 'dipinjam'    ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan"{{ $peminjaman->status == 'dikembalikan'? 'selected' : '' }}>Dikembalikan</option>
            </select>
        </div>

        @if($peminjaman->denda > 0)
        <div class="denda-preview">
            <div class="label">Total Denda Tercatat</div>
            <div class="value">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</div>
        </div>
        @endif

        <div class="d-flex align-items-center mt-3">
            <button type="submit" class="btn-simpan">Update</button>
            <a href="/perpustakaan/peminjaman" class="btn-batal">Kembali</a>
        </div>
    </form>
</div>

@endsection
