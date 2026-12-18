@extends('layouts.app')

@section('title', 'Kelola Event - SeminarKu')

@section('content')

<style>
    .event-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .event-header h1 {
        margin: 0;
        color: #243b6b;
    }

    .event-header p {
        color: #64748b;
        margin-bottom: 0;
    }

    .event-button {
        display: inline-block;
        padding: 10px 16px;
        background: #243b6b;
        color: white;
        text-decoration: none;
        border-radius: 7px;
    }

    .event-search {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }

    .event-search input {
        flex: 1;
        min-width: 0;
        padding: 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
    }

    .event-search button {
        padding: 10px 18px;
        background: #243b6b;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .event-table-wrapper {
        overflow-x: auto;
    }

    .event-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .event-table th,
    .event-table td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        vertical-align: middle;
    }

    .event-table th {
        background: #f1f5f9;
        color: #334155;
    }

    .event-table img {
        width: 65px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }

    .action-link {
        display: inline-block;
        padding: 6px 9px;
        margin: 2px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        background: #2563eb;
    }

    .action-edit {
        background: #d97706;
    }

    .action-delete {
        padding: 7px 9px;
        border: none;
        border-radius: 5px;
        background: #dc2626;
        color: white;
        cursor: pointer;
    }

    .empty-data {
        text-align: center !important;
        color: #64748b;
        padding: 30px !important;
    }
</style>

<div class="event-header">
    <div>
        <h1>Kelola Event Seminar</h1>
        <p>Kelola informasi dan jadwal seminar SeminarKu.</p>
    </div>

    <a href="{{ route('event.create') }}" class="event-button">
        + Tambah Event
    </a>
</div>

<form action="{{ route('event.index') }}" method="GET" class="event-search">
    <input
        type="text"
        name="cari"
        value="{{ request('cari') }}"
        placeholder="Cari nama event seminar..."
    >

    <button type="submit">Cari</button>
</form>

<div class="event-table-wrapper">
    <table class="event-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Poster</th>
                <th>Nama Event</th>
                <th>Kategori</th>
                <th>Tanggal Mulai</th>
                <th>Lokasi</th>
                <th>Kuota</th>
                <th>Harga Tiket</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($event as $item)
                <tr>
                    <td>{{ $event->firstItem() + $loop->index }}</td>

                    <td>
                        @if($item->poster)
                            <img
                                src="{{ asset('storage/' . $item->poster) }}"
                                alt="Poster {{ $item->nama_event }}"
                            >
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $item->nama_event }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>
                        {{ $item->tanggal_mulai
                            ? $item->tanggal_mulai->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kuota }}</td>
                    <td>Rp {{ number_format((float) $item->harga_tiket, 0, ',', '.') }}</td>
                    <td>{{ $item->status }}</td>

                    <td>
                        <a href="{{ route('event.show', $item->id) }}"
                           class="action-link">
                            Detail
                        </a>

                        <a href="{{ route('event.edit', $item->id) }}"
                           class="action-link action-edit">
                            Edit
                        </a>

                        <form
                            action="{{ route('event.destroy', $item->id) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Yakin ingin menghapus event ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="action-delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty-data">
                        Belum ada data event seminar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px;">
    {{ $event->links() }}
</div>

@endsection