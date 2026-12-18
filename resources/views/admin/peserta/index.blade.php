
@extends('layouts.app')

@section('title', 'Data Peserta - SeminarKu')

@section('content')

<style>
    .page-header {
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #243b6b;
        margin-bottom: 8px;
    }

    .search-box {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-box input {
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        flex: 1;
        min-width: 220px;
    }

    .btn {
        padding: 11px 18px;
        border: none;
        border-radius: 6px;
        background: #243b6b;
        color: white;
        text-decoration: none;
        cursor: pointer;
    }

    .table-wrapper {
        overflow-x: auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    th, td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 14px;
    }

    th {
        background: #243b6b;
        color: white;
    }

    tr:hover {
        background: #f8fafc;
    }

    .empty {
        text-align: center;
        padding: 25px;
        color: #64748b;
    }

    .pagination {
        margin-top: 20px;
    }
</style>

<div class="page-header">
    <h1>Data Peserta</h1>
    <p>Daftar peserta yang telah mendaftar di sistem SeminarKu.</p>
</div>

<form action="{{ route('admin.peserta.index') }}" method="GET" class="search-box">
    <input
        type="text"
        name="cari"
        placeholder="Cari nama, NIM, email, atau nomor HP..."
        value="{{ $cari }}"
    >

    <button type="submit" class="btn">Cari</button>

    <a href="{{ route('admin.peserta.index') }}" class="btn">Reset</a>
</form>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Lengkap</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Instansi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($peserta as $item)
                <tr>
                    <td>{{ $peserta->firstItem() + $loop->index }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->nim ?? '-' }}</td>
                    <td>{{ $item->user->email ?? '-' }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $item->instansi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Belum ada data peserta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $peserta->links() }}
</div>

@endsection
