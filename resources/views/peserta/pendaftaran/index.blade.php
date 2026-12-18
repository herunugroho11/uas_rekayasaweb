
@extends('layouts.app')

@section('title', 'Daftar Seminar')

@section('content')
<div class="page-header">
    <h1>Daftar Seminar</h1>
    <p>Pilih seminar yang ingin kamu ikuti.</p>
</div>

@if($event->count() > 0)
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
        @foreach($event as $item)
            <div style="border:1px solid #e2e8f0;border-radius:12px;padding:20px;background:white;">
                @if($item->poster)
                    <img src="{{ asset('storage/'.$item->poster) }}"
                         alt="Poster {{ $item->nama_event }}"
                         style="width:100%;height:180px;object-fit:cover;border-radius:8px;">
                @endif

                <h3>{{ $item->nama_event }}</h3>

                <p><strong>Kategori:</strong> {{ $item->kategori->nama_kategori }}</p>
                <p><strong>Lokasi:</strong> {{ $item->lokasi }}</p>
                <p><strong>Tanggal:</strong> {{ $item->tanggal_mulai->format('d-m-Y H:i') }}</p>
                <p><strong>Kuota:</strong> {{ $item->pendaftaran()->count() }} / {{ $item->kuota }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($item->harga_tiket, 0, ',', '.') }}</p>

                <form action="{{ route('peserta.pendaftaran.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $item->id }}">

                    <button type="submit"
                        style="background:#1e3a8a;color:white;padding:10px 18px;border:0;border-radius:7px;cursor:pointer;">
                        Daftar Seminar
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@else
    <div style="padding:25px;background:#f1f5f9;border-radius:10px;">
        Belum ada seminar yang tersedia untuk pendaftaran.
    </div>
@endif
@endsection
