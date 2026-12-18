@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="page-header">
    <h1>Verifikasi Pembayaran</h1>
    <p>Periksa bukti pembayaran peserta dan tentukan status verifikasinya.</p>
</div>

@if($pembayaran->count() > 0)
    <div style="display:grid;gap:20px;">
        @foreach($pembayaran as $item)
            <div style="background:white;border:1px solid #e2e8f0;border-radius:12px;padding:22px;">

                <h3 style="margin-top:0;">
                    {{ $item->pendaftaran->event->nama_event }}
                </h3>

                <p><strong>Nama Peserta:</strong> {{ $item->pendaftaran->peserta->nama_lengkap }}</p>
                <p><strong>Email:</strong> {{ $item->pendaftaran->peserta->user->email }}</p>
                <p><strong>Kode Tiket:</strong> {{ $item->pendaftaran->kode_tiket }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ $item->metode_pembayaran }}</p>
                <p><strong>Jumlah Bayar:</strong> Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</p>
                <p><strong>Tanggal Pembayaran:</strong> {{ $item->tanggal_bayar?->format('d-m-Y H:i') ?? '-' }}</p>
                <p><strong>Status:</strong> {{ $item->status }}</p>

                <div style="margin:18px 0;">
                    <strong>Bukti Pembayaran:</strong>
                    <br><br>

                    @php
                        $disk = \Illuminate\Support\Facades\Storage::disk('local');
                        $ekstensi = strtolower(pathinfo($item->bukti_pembayaran, PATHINFO_EXTENSION));
                        $gambarUri = null;

                        if (in_array($ekstensi, ['jpg', 'jpeg', 'png']) && $disk->exists($item->bukti_pembayaran)) {
                            $pathGambar = $disk->path($item->bukti_pembayaran);
                            $mimeGambar = mime_content_type($pathGambar);

                            if ($mimeGambar && in_array($mimeGambar, ['image/jpeg', 'image/png'])) {
                                $gambarUri = 'data:' . $mimeGambar . ';base64,' . base64_encode($disk->get($item->bukti_pembayaran));
                            }
                        }
                    @endphp

                    @if($gambarUri)
                        <a href="{{ $gambarUri }}" target="_blank">
                            <img
                                src="{{ $gambarUri }}"
                                alt="Bukti Pembayaran"
                                style="display:block;width:auto;height:auto;max-width:100%;max-height:450px;object-fit:contain;border:1px solid #e2e8f0;border-radius:8px;"
                            >
                        </a>
                    @elseif($ekstensi === 'pdf')
                        <a href="{{ route('admin.pembayaran.bukti', $item->id) }}" target="_blank">
                            Lihat Bukti Pembayaran PDF
                        </a>
                    @else
                        <p style="color:#dc2626;">Bukti pembayaran tidak ditemukan atau format tidak didukung.</p>
                    @endif
                </div>

                @if($item->status === 'Menunggu Verifikasi')
                    <form action="{{ route('admin.pembayaran.update', $item->id) }}"
                          method="POST"
                          style="margin-top:20px;">

                        @csrf
                        @method('PUT')

                        <label for="catatan_admin_{{ $item->id }}">
                            <strong>Catatan Admin</strong>
                        </label>

                        <textarea
                            name="catatan_admin"
                            id="catatan_admin_{{ $item->id }}"
                            rows="3"
                            placeholder="Masukkan catatan jika diperlukan..."
                            style="display:block;width:100%;padding:10px;margin:8px 0 15px;border:1px solid #cbd5e1;border-radius:8px;"
                        ></textarea>

                        <button type="submit" name="status" value="Diterima"
                            style="background:#15803d;color:white;border:0;padding:11px 18px;border-radius:8px;cursor:pointer;margin-right:8px;"
                            onclick="return confirm('Terima pembayaran ini?')">
                            Terima Pembayaran
                        </button>

                        <button type="submit" name="status" value="Ditolak"
                            style="background:#dc2626;color:white;border:0;padding:11px 18px;border-radius:8px;cursor:pointer;"
                            onclick="return confirm('Tolak pembayaran ini?')">
                            Tolak Pembayaran
                        </button>
                    </form>
                @else
                    <div style="background:#f1f5f9;padding:12px;border-radius:8px;margin-top:15px;">
                        <strong>Catatan Admin:</strong>
                        {{ $item->catatan_admin ?: 'Tidak ada catatan.' }}
                    </div>
                @endif

            </div>
        @endforeach
    </div>

    <div style="margin-top:20px;">
        {{ $pembayaran->links() }}
    </div>
@else
    <div style="background:white;padding:25px;border-radius:12px;text-align:center;">
        Belum ada pembayaran yang masuk.
    </div>
@endif
@endsection