@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
<h3>Tambah Buku</h3>

<form action="/perpustakaan/buku" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-control" required id="kategori_select" onchange="updateRak()">
            <option value="" data-nama="">-- Pilih Kategori --</option>
            @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}" data-nama="{{ htmlspecialchars($kategori->nama_kategori) }}">{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Rak</label>
        <input type="text" name="rak" id="rak_input" class="form-control bg-light" readonly placeholder="Otomatis terisi berdasarkan kategori...">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Cover Buku</label>
        <input type="file" name="cover" id="cover" accept="image/*" class="form-control" onchange="previewImage()">
        <img id="cover-preview" class="img-fluid mt-2 d-none" style="max-height: 150px; border-radius: 8px;">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/perpustakaan/buku" class="btn btn-secondary">Kembali</a>
</form>

<script>
async function updateRak() {
    const select = document.getElementById('kategori_select');
    const kategoriId = select.value;
    const inputRak = document.getElementById('rak_input');

    if (!kategoriId) {
        inputRak.value = '';
        return;
    }

    try {
        const response = await fetch(`/perpustakaan/kategori/${kategoriId}/rak-info`);
        if (response.ok) {
            const data = await response.json();
            inputRak.value = data.rak ? data.rak : '-';
        } else {
            inputRak.value = '-';
        }
    } catch (e) {
        console.error(e);
        inputRak.value = '-';
    }
}

function previewImage() {
    const cover = document.querySelector('#cover');
    const preview = document.querySelector('#cover-preview');

    if(cover.files && cover.files[0]) {
        preview.style.display = 'block';
        preview.classList.remove('d-none');
        
        const oFReader = new FileReader();
        oFReader.readAsDataURL(cover.files[0]);

        oFReader.onload = function(oFREvent) {
            preview.src = oFREvent.target.result;
        }
    } else {
        preview.classList.add('d-none');
        preview.src = "";
    }
}
</script>
@endsection
