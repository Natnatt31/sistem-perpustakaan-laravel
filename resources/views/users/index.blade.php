@extends('layouts.admin')

@section('title', 'Data Users')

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

    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .role-admin { background: #E2F6ED; color: #05CD99; }
    .role-user { background: #EEF2FF; color: #4318FF; }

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
</style>




<div class="table-card">
    <div class="page-action-bar">
        <h4>👥 Data Users</h4>
        <a href="/perpustakaan/users/add" class="btn-add">+ Tambah User</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $key => $user)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td style="color:#A3AED0;">{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'admin')
                            <span class="role-badge role-admin">Admin</span>
                        @else
                            <span class="role-badge role-user">User</span>
                        @endif
                    </td>
                    <td>
                        <a href="/perpustakaan/users/edit/{{ $user->id }}" class="btn-edit-sm">Edit</a>
                        <form action="/perpustakaan/users/{{ $user->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
