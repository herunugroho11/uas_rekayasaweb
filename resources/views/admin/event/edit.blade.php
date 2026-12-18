<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Event - SeminarKu</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;padding:30px;color:#263248}
        .container{max-width:750px;margin:auto;background:white;padding:30px;border-radius:12px}
        label{display:block;margin-top:15px;font-weight:bold}
        input,select,textarea{width:100%;padding:11px;margin-top:7px;border:1px solid #ccc;border-radius:6px;box-sizing:border-box}
        textarea{min-height:100px}
        .btn{padding:11px 17px;border:0;border-radius:5px;color:white;text-decoration:none;cursor:pointer;background:#3157a4;margin-top:20px}
        .back{background:#64748b}
        .error{color:#c62828;font-size:13px;margin-top:5px}
        img{max-width:180px;display:block;margin-top:10px}
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Event Seminar</h1>
    <p>Perbarui informasi kegiatan seminar.</p>

    <form action="{{ route('event.update',$event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Kategori Seminar</label>
        <select name="kategori_event_id" required>
            @foreach($kategori as $item)
                <option value="{{ $item->id }}" @selected(old('kategori_event_id',$event->kategori_event_id) == $item->id)>{{ $item->nama_kategori }}</option>
            @endforeach
        </select>
        @error('kategori_event_id') <div class="error">{{ $message }}</div> @enderror

        <label>Nama Event</label>
        <input type="text" name="nama_event" value="{{ old('nama_event',$event->nama_event) }}" required>
        @error('nama_event') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ old('deskripsi',$event->deskripsi) }}</textarea>
        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

        <label>Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi',$event->lokasi) }}" required>
        @error('lokasi') <div class="error">{{ $message }}</div> @enderror

        <label>Tanggal dan Waktu Mulai</label>
        <input type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai',$event->tanggal_mulai->format('Y-m-d\TH:i')) }}" required>
        @error('tanggal_mulai') <div class="error">{{ $message }}</div> @enderror

        <label>Tanggal dan Waktu Selesai</label>
        <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai',$event->tanggal_selesai->format('Y-m-d\TH:i')) }}" required>
        @error('tanggal_selesai') <div class="error">{{ $message }}</div> @enderror

        <label>Batas Pendaftaran</label>
        <input type="datetime-local" name="batas_pendaftaran" value="{{ old('batas_pendaftaran',$event->batas_pendaftaran->format('Y-m-d\TH:i')) }}" required>
        @error('batas_pendaftaran') <div class="error">{{ $message }}</div> @enderror

        <label>Kuota Peserta</label>
        <input type="number" name="kuota" min="1" value="{{ old('kuota',$event->kuota) }}" required>
        @error('kuota') <div class="error">{{ $message }}</div> @enderror

        <label>Harga Tiket (Rupiah)</label>
        <input type="number" name="harga_tiket" min="0" step="0.01" value="{{ old('harga_tiket',$event->harga_tiket) }}" required>
        @error('harga_tiket') <div class="error">{{ $message }}</div> @enderror

        <label>Poster Saat Ini</label>
        @if($event->poster)
            <img src="{{ asset('storage/'.$event->poster) }}" alt="Poster event">
        @else
            <p>Belum ada poster.</p>
        @endif

        <label>Ganti Poster (JPG/PNG, maksimal 2 MB)</label>
        <input type="file" name="poster" accept=".jpg,.jpeg,.png">
        @error('poster') <div class="error">{{ $message }}</div> @enderror

        <label>Status Event</label>
        <select name="status" required>
            <option value="Draft" @selected(old('status',$event->status) == 'Draft')>Draft</option>
            <option value="Dibuka" @selected(old('status',$event->status) == 'Dibuka')>Dibuka</option>
            <option value="Ditutup" @selected(old('status',$event->status) == 'Ditutup')>Ditutup</option>
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('event.index') }}" class="btn back">Kembali</a>
    </form>
</div>
</body>
</html>