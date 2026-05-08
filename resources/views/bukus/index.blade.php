@extends('layouts.admin')

@section('title', 'Data Buku')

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
    .stok-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .stok-ada   { background: #E2F6ED; color: #05CD99; }
    .stok-habis { background: #FFE5E5; color: #E31A1A; }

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
    .modal-body    { padding: 24px; }
    .modal-icon    { font-size: 48px; margin-bottom: 12px; }
</style>




<div class="table-card">
    <div class="page-action-bar d-flex flex-wrap gap-2">
        <h4 class="mb-0">📚 Data Buku</h4>
        
        <form action="{{ url('/perpustakaan/buku') }}" method="GET" class="d-flex align-items-center gap-2 mb-0">
            @if($viewType === 'rak')
                <input type="hidden" name="view" value="rak">
                <a href="/perpustakaan/buku" class="btn btn-secondary btn-sm" style="border-radius:10px; padding:8px 16px;">
                    <i class="bi bi-list-task"></i> Tabel
                </a>
            @else
                <a href="/perpustakaan/buku?view=rak" class="btn btn-info btn-sm text-white" style="border-radius:10px; padding:8px 16px; background:#00B5B8; border:none;">
                    <i class="bi bi-collection"></i> Per Rak
                </a>
            @endif

            <select name="filter_rak" class="form-select form-select-sm" style="width:120px; border-radius:10px;" onchange="this.form.submit()">
                <option value="">Semua Rak</option>
                @foreach($daftarRak ?? [] as $rak)
                    <option value="{{ $rak }}" {{ request('filter_rak') == $rak ? 'selected' : '' }}>Rak {{ $rak }}</option>
                @endforeach
            </select>
            
            <a href="/perpustakaan/buku/add" class="btn-add ms-2">+ Tambah Buku</a>
        </form>
    </div>

    @if($viewType === 'rak')
        <div class="rak-view-container mt-4">
            @forelse($bukusPerRak as $namaRak => $bukuList)
                <div class="mb-4">
                    <h5 class="fw-bold d-flex align-items-center" style="color:var(--brand-color);">
                        <i class="bi bi-bookshelf me-2 fs-4"></i> {{ $namaRak }}
                        <span class="badge bg-secondary ms-2 rounded-pill" style="font-size:12px;">{{ count($bukuList) }} Buku</span>
                    </h5>
                    <hr>
                    <div class="row mt-3">
                        @foreach($bukuList as $buku)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                <div class="card h-100 border-0" style="box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius:15px; transition: transform 0.2s; overflow: hidden;">
                                    @if($buku->cover)
                                        <img src="{{ asset('storage/covers/'.$buku->cover) }}" class="card-img-top" alt="Cover" style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                                            <i class="bi bi-book fs-1"></i>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <h6 class="fw-bold text-truncate" title="{{ $buku->judul }}">{{ $buku->judul }}</h6>
                                        <p class="text-muted small mb-2"><i class="bi bi-person"></i> {{ $buku->penulis }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="badge bg-light text-dark">{{ $buku->kategori->nama_kategori ?? '-' }}</span>
                                            @if($buku->stok > 0)
                                                <span class="stok-badge stok-ada">{{ $buku->stok }} tersisa</span>
                                            @else
                                                <span class="stok-badge stok-habis">Habis</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">Belum ada buku per rak.</div>
            @endforelse
        </div>
    @else
        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th>Rak</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukus as $key => $buku)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            @if($buku->cover)
                                <img src="{{ asset('storage/covers/'.$buku->cover) }}" alt="Cover" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                            @else
                                <img src="https://via.placeholder.com/50x70?text=No+Cover" alt="No Cover" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                            @endif
                        </td>
                        <td><strong>{{ $buku->judul }}</strong></td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>
                        <td>{{ $buku->kategori->nama_kategori ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark p-2">{{ $buku->rak ?? '-' }}</span></td>
                        <td>
                            @if($buku->stok > 0)
                                <span class="stok-badge stok-ada">{{ $buku->stok }} tersedia</span>
                            @else
                                <span class="stok-badge stok-habis">Habis</span>
                            @endif
                        </td>
                    <td>
                        {{-- Tombol Edit --}}
                        <button type="button" class="btn-edit-sm"
                            onclick="konfirmasiEdit(
                                '/perpustakaan/buku/edit/{{ $buku->id }}',
                                '{{ addslashes($buku->judul) }}'
                            )">
                            Edit
                        </button>

                        {{-- Tombol Hapus --}}
                        <button type="button" class="btn-hapus-sm"
                            onclick="konfirmasiHapus(
                                'form-hapus-buku-{{ $buku->id }}',
                                '{{ addslashes($buku->judul) }}'
                            )">
                            Hapus
                        </button>

                        {{-- Hidden form untuk DELETE --}}
                        <form id="form-hapus-buku-{{ $buku->id }}"
                              action="/perpustakaan/buku/{{ $buku->id }}"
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
    @endif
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
    function konfirmasiHapus(formId, namaData) {
        document.getElementById('hapus-nama-label').textContent = namaData;
        const btnHapus = document.getElementById('btn-konfirmasi-hapus');
        btnHapus.onclick = function () {
            document.getElementById(formId).submit();
        };
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    function konfirmasiEdit(url, namaData) {
        document.getElementById('edit-nama-label').textContent = namaData;
        document.getElementById('btn-konfirmasi-edit').href = url;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>

@endsection
