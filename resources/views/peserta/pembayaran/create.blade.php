
@extends('layouts.app')

@section('title', 'Pembayaran Seminar')

@section('content')
<div class="page-header">
    <h1>Pembayaran Seminar</h1>
    <p>Unggah bukti pembayaran untuk menyelesaikan pendaftaran seminar.</p>
</div>

<div style="max-width:650px;margin:0 auto;background:white;padding:25px;border-radius:12px;border:1px solid #e2e8f0;">

    <h2 style="margin-top:0;">{{ $pendaftaran->event->nama_event }}</h2>

    <p><strong>Kode Tiket:</strong> {{ $pendaftaran->kode_tiket }}</p>

    <p><strong>Lokasi:</strong> {{ $pendaftaran->event->lokasi }}</p>

    <p><strong>Tanggal Seminar:</strong>
        {{ $pendaftaran->event->tanggal_mulai->format('d-m-Y H:i') }}
    </p>

    <div style="background:#eff6ff;padding:18px;border-radius:10px;margin:20px 0;">
        <p style="margin:0 0 5px;">Total yang harus dibayar</p>
        <h2 style="margin:0;color:#1d4ed8;">
            Rp {{ number_format($pendaftaran->event->harga_tiket, 0, ',', '.') }}
        </h2>
    </div>

    <form action="{{ route('peserta.pembayaran.store', $pendaftaran->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div style="margin-bottom:18px;">
            <label for="metode_pembayaran"><strong>Metode Pembayaran</strong></label>

            <select name="metode_pembayaran"
                    id="metode_pembayaran"
                    required
                    style="width:100%;padding:12px;margin-top:8px;border:1px solid #cbd5e1;border-radius:8px;">

                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>
                    Transfer Bank
                </option>
                <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>
                    E-Wallet
                </option>
            </select>

            @error('metode_pembayaran')
                <p style="color:#dc2626;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label for="bukti_pembayaran"><strong>Upload Bukti Pembayaran</strong></label>

            <input type="file"
                   name="bukti_pembayaran"
                   id="bukti_pembayaran"
                   accept=".jpg,.jpeg,.png,.pdf"
                   required
                   style="display:block;width:100%;padding:12px;margin-top:8px;border:1px solid #cbd5e1;border-radius:8px;">

            <small style="color:#64748b;">
                Format JPG, JPEG, PNG, atau PDF. Ukuran maksimal 2 MB.
            </small>

            @error('bukti_pembayaran')
                <p style="color:#dc2626;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <button type="submit"
                    style="background:#1d4ed8;color:white;border:0;padding:12px 20px;border-radius:8px;cursor:pointer;">
                Kirim Bukti Pembayaran
            </button>

            <a href="{{ route('peserta.seminar.saya') }}"
               style="background:#e2e8f0;color:#334155;padding:12px 20px;border-radius:8px;text-decoration:none;">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
