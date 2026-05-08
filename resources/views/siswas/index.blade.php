@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')

<style>
    .table-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0px 18px 40px rgba(112, 144, 176, 0.12);
        padding: 24px;
        margin-bottom: 24px;
    }
    .page-action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .page-action-bar h4 {
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }
    .btn-add {
        background: #4318FF;
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
        text-decoration: none;
    }
    .btn-add:hover { background: #3311cc; color: #fff; }

    .table { border-collapse: separate; border-spacing: 0; }
    .table thead th {
        background: #F4F7FE;
        color: #A3AED0;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        border: none;
        padding: 14px 16px;
    }
    .table tbody td {
        border: none;
        border-bottom: 1px solid #F4F7FE;
        padding: 14px 16px;
        vertical-align: middle;
        color: #2B3674;
        font-size: 14px;
    }
    .kelas-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #EEF2FF;
        color: #4318FF;
    }

    .btn-edit-sm {
        background: #EEF2FF;
        color: #4318FF;
        border: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        margin-right: 4px;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-edit-sm:hover { background: #dde4ff; color: #4318FF; }
    .btn-hapus-sm {
        background: #FFE5E5;
        color: #E31A1A;
        border: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-hapus-sm:hover { background: #fccfcf; }

    /* Modal */
    .modal-content { border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
    .modal-header  { border-bottom: 1px solid #F4F7FE; padding: 20px 24px 16px; }
    .modal-body    { padding: 24px; }
    .modal-footer  { border-top: 1px solid #F4F7FE; padding: 16px 24px 20px; }
    .modal-icon    { font-size: 48px; margin-bottom: 12px; }
</style>




<div class="table-card">
    <div class="page-action-bar">
        <h4>🎓 Data Siswa</h4>
        <a href="/perpustakaan/siswa/add" class="btn-add">+ Tambah Siswa</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswas as $key => $siswa)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><strong>{{ $siswa->nama }}</strong></td>
                    <td style="color:#A3AED0; font-size:13px;">{{ $siswa->nis }}</td>
                    <td><span class="kelas-badge">{{ $siswa->kelas }}</span></td>
                    <td>{{ $siswa->jurusan }}</td>
                    <td>
                        {{-- Tombol Edit --}}
                        <button type="button" class="btn-edit-sm"
                            onclick="konfirmasiEdit(
                                '/perpustakaan/siswa/edit/{{ $siswa->id }}',
                                '{{ addslashes($siswa->nama) }}'
                            )">
                            Edit
                        </button>

                        {{-- Tombol Hapus --}}
                        <button type="button" class="btn-hapus-sm"
                            onclick="konfirmasiHapus(
                                'form-hapus-siswa-{{ $siswa->id }}',
                                '{{ addslashes($siswa->nama) }}'
                            )">
                            Hapus
                        </button>

                        {{-- Hidden form untuk DELETE --}}
                        <form id="form-hapus-siswa-{{ $siswa->id }}"
                              action="/perpustakaan/siswa/{{ $siswa->id }}"
                              method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ── Modal Konfirmasi Hapus ───────────────────────────────────────── --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content text-center">
            <div class="modal-body py-4 px-4">
                <div class="modal-icon">🗑️</div>
                <h5 class="fw-bold mb-2" style="color:#2B3674;">Hapus Data?</h5>
                <p class="text-muted mb-1" id="hapus-nama-label" style="font-size:14px;"></p>
                <p class="mb-4" style="font-size:13px; color:#A3AED0;">
                    Apakah Anda yakin ingin menghapus data ini?<br>
                    <strong style="color:#E31A1A;">Tindakan ini tidak dapat dibatalkan.</strong>
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light fw-semibold px-4"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger fw-bold px-4"
                        id="btn-konfirmasi-hapus">
                        <i class="bi bi-trash me-1"></i> Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Modal Konfirmasi Edit ────────────────────────────────────────── --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content text-center">
            <div class="modal-body py-4 px-4">
                <div class="modal-icon">✏️</div>
                <h5 class="fw-bold mb-2" style="color:#2B3674;">Edit Data?</h5>
                <p class="text-muted mb-1" id="edit-nama-label" style="font-size:14px;"></p>
                <p class="mb-4" style="font-size:13px; color:#A3AED0;">
                    Apakah Anda yakin ingin mengedit data ini?
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light fw-semibold px-4"
                        data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="btn-konfirmasi-edit"
                        class="btn btn-primary fw-bold px-4">
                        <i class="bi bi-pencil me-1"></i> Ya, Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Tombol hapus: tampilkan modal, isi target form
    function konfirmasiHapus(formId, namaData) {
        document.getElementById('hapus-nama-label').textContent = namaData;
        const btnHapus = document.getElementById('btn-konfirmasi-hapus');
        btnHapus.onclick = function () {
            document.getElementById(formId).submit();
        };
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    // Tombol edit: tampilkan modal, set link redirect
    function konfirmasiEdit(url, namaData) {
        document.getElementById('edit-nama-label').textContent = namaData;
        document.getElementById('btn-konfirmasi-edit').href = url;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>

@endsection
