@extends('layouts.app')

@section('title', 'Seminar Saya')

@section('content')
<div class="page-header">
    <h1>Seminar Saya</h1>
    <p>Daftar seminar yang sudah kamu ikuti.</p>
</div>

@if($pendaftaran->count() > 0)
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
        @foreach($pendaftaran as $item)
            <div style="border:1px solid #e2e8f0;border-radius:12px;padding:20px;background:white;">

                <h3>{{ $item->event->nama_event }}</h3>

                <p><strong>Kategori:</strong> {{ $item->event->kategori->nama_kategori }}</p>

                <p><strong>Lokasi:</strong> {{ $item->event->lokasi }}</p>

                <p><strong>Tanggal:</strong>
                    {{ $item->event->tanggal_mulai->format('d-m-Y H:i') }}
                </p>

                <p><strong>Kode Tiket:</strong></p>

                <div style="background:#eff6ff;padding:12px;border-radius:8px;font-weight:bold;letter-spacing:1px;">
                    {{ $item->kode_tiket }}
                </div>

                <p><strong>Status Pendaftaran:</strong> {{ $item->status }}</p>

                <p><strong>Harga:</strong>
                    Rp {{ number_format($item->event->harga_tiket, 0, ',', '.') }}
                </p>

                @if($item->pembayaran)
                    <p><strong>Status Pembayaran:</strong>
                        {{ $item->pembayaran->status }}
                    </p>

                    @if($item->pembayaran->status === 'Menunggu Verifikasi')
                        <p style="color:#d97706;">
                            Bukti pembayaran sudah dikirim dan menunggu verifikasi admin.
                        </p>
                    @elseif($item->pembayaran->status === 'Diterima')
                        <p style="color:#16a34a;">
                            Pembayaran berhasil diverifikasi. Pendaftaran seminar kamu telah dikonfirmasi.
                        </p>
                    @elseif($item->pembayaran->status === 'Ditolak')
                        <p style="color:#dc2626;">
                            Pembayaran ditolak oleh admin. Silakan hubungi admin untuk informasi lebih lanjut.
                        </p>
                    @endif

                @elseif($item->event->harga_tiket > 0)
                    <p><strong>Status Pembayaran:</strong> Belum melakukan pembayaran</p>

                    <a href="{{ route('peserta.pembayaran.create', $item->id) }}"
                       style="display:inline-block;background:#1d4ed8;color:white;padding:11px 18px;border-radius:8px;text-decoration:none;margin-top:10px;">
                        Bayar Sekarang
                    </a>

                @else
                    <p><strong>Status Pembayaran:</strong> Gratis</p>
                @endif

            </div>
        @endforeach
    </div>
@else
    <div style="background:white;padding:25px;border-radius:12px;text-align:center;">
        Kamu belum mendaftar seminar apa pun.
    </div>
@endif
@endsection