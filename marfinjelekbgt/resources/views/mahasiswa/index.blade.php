<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        body {
            background-color: #F8F8F8;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 1200px;
            padding: 20px;
            background-color: white;
            margin: 20px auto;
            box-shadow: 1px 0px 10px, -1px 0px 10px;
        }

        h1 {
            text-align: center;
            font-family: Cambria, "Times New Roman", serif;
            margin-bottom: 20px;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }

        .btn {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 2px;
            border: none;
            cursor: pointer;
            font-size: 14px;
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

        table {
            border-collapse: collapse;
            border-spacing: 0;
            border: 1px black solid;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            border: 1px black solid;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #F2F2F2;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        .actions {
            white-space: nowrap;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Mahasiswa</h1>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">Tambah Mahasiswa</a>

        @if($mahasiswa->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Fakultas</th>
                        <th>Jurusan</th>
                        <th>IPK</th>
                        <th class="actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswa as $mhs)
                        <tr>
                            <td>{{ $mhs->nim }}</td>
                            <td>{{ $mhs->nama }}</td>
                            <td>{{ $mhs->tempat_lahir }}</td>
                            <td>{{ $mhs->tanggal_lahir->format('d-m-Y') }}</td>
                            <td>{{ $mhs->fakultas }}</td>
                            <td>{{ $mhs->jurusan }}</td>
                            <td>{{ $mhs->ipk }}</td>
                            <td class="actions">
                                <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-primary">Detail</a>
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mahasiswa {{ $mhs->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                <p>Belum ada data mahasiswa. <a href="{{ route('mahasiswa.create') }}">Tambah mahasiswa pertama</a></p>
            </div>
        @endif
    </div>

    <script>
        // Additional client-side validation for delete confirmation
        function confirmDelete(name) {
            return confirm('Apakah Anda yakin ingin menghapus mahasiswa ' + name + '? Tindakan ini tidak dapat dibatalkan.');
        }
    </script>
</body>
</html>
