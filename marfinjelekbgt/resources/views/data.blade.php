<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<style>
/* ====GLOBAL STYLE==== */
body {
  background-color: #F8F8F8;
}

div.container {
  width: 960px;
  padding: 10px 50px 50px;
  background-color: white;
  margin: 20px auto;
  box-shadow: 1px 0px 10px, -1px 0px 10px;
}

h1 {
  text-align: center;
  font-family: Cambria, "Times New Roman", serif;
  clear: both;
}

/* ======TABLE====== */
table {
  border-collapse: collapse;
  border-spacing: 0;
  border: 1px black solid;
  width: 100%;
}

th, td {
  padding: 8px 15px;
  border: 1px black solid;
}

tr:nth-child(2n+3) {
  background-color: #F2F2F2;
}

/* ======BUTTONS====== */
.btn {
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 4px;
  display: inline-block;
  margin: 2px;
  border: none;
  cursor: pointer;
  font-size: 12px;
}

.btn-primary {
  background-color: #007bff;
  color: white;
}

.btn-success {
  background-color: #28a745;
  color: white;
}

.btn-warning {
  background-color: #ffc107;
  color: black;
}

.btn-danger {
  background-color: #dc3545;
  color: white;
}

.btn:hover {
  opacity: 0.8;
}

/* ======MESSAGES====== */
.alert {
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 4px;
}

.alert-success {
  color: #155724;
  background-color: #d4edda;
  border: 1px solid #c3e6cb;
}

.alert-error {
  color: #721c24;
  background-color: #f8d7da;
  border: 1px solid #f5c6cb;
}

</style>
<body>
    <div class="container">
        <h1>Data Mahasiswa</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div style="margin-bottom: 20px;">
            <a href="{{ route('data.create') }}" class="btn btn-success">Tambah Mahasiswa</a>
        </div>

        <table border="1">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Fakultas</th>
                <th>Jurusan</th>
                <th>IPK</th>
                <th>Aksi</th>
            </tr>
            @forelse ($mahasiswa as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->tempat_lahir }}</td>
                <td>{{ $mhs->tanggal_lahir ? \Carbon\Carbon::parse($mhs->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                <td>{{ $mhs->fakultas }}</td>
                <td>{{ $mhs->jurusan }}</td>
                <td>{{ $mhs->ipk }}</td>
                <td>
                    <a href="{{ route('data.show', $mhs->id) }}" class="btn btn-primary">Detail</a>
                    <a href="{{ route('data.edit', $mhs->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('data.destroy', $mhs->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mahasiswa {{ $mhs->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px;">
                    Tidak ada data mahasiswa. <a href="{{ route('data.create') }}">Tambah mahasiswa pertama</a>
                </td>
            </tr>
            @endforelse
        </table>
    </div>
</body>
</html>
