<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Event - SeminarKu</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;padding:30px;color:#263248}
        .container{max-width:800px;margin:auto;background:white;padding:30px;border-radius:12px}
        img{max-width:300px;max-height:250px;object-fit:contain}
        .btn{display:inline-block;padding:10px 15px;border-radius:5px;color:white;text-decoration:none;background:#3157a4;margin-top:20px}
        .back{background:#64748b}
    </style>
</head>
<body>
<div class="container">
    <h1>Detail Event Seminar</h1>

    @if($event->poster)
        <img src="{{ asset('storage/'.$event->poster) }}" alt="Poster seminar">
    @endif

    <p><strong>Nama Event</strong></p>
    <p>{{ $event->nama_event }}</p>

    <p><strong>Kategori</strong></p>
    <p>{{ $event->kategori->nama_kategori ?? '-' }}</p>

    <p><strong>Deskripsi</strong></p>
    <p>{{ $event->deskripsi }}</p>

    <p><strong>Lokasi</strong></p>
    <p>{{ $event->lokasi }}</p>

    <p><strong>Tanggal Mulai</strong></p>
    <p>{{ $event->tanggal_mulai->format('d-m-Y H:i') }}</p>

    <p><strong>Tanggal Selesai</strong></p>
    <p>{{ $event->tanggal_selesai->format('d-m-Y H:i') }}</p>

    <p><strong>Batas Pendaftaran</strong></p>
    <p>{{ $event->batas_pendaftaran->format('d-m-Y H:i') }}</p>

    <p><strong>Kuota</strong></p>
    <p>{{ $event->kuota }} peserta</p>

    <p><strong>Harga Tiket</strong></p>
    <p>Rp {{ number_format($event->harga_tiket,0,',','.') }}</p>

    <p><strong>Status</strong></p>
    <p>{{ $event->status }}</p>

    <a href="{{ route('event.edit',$event->id) }}" class="btn">Edit</a>
    <a href="{{ route('event.index') }}" class="btn back">Kembali</a>
</div>
</body>
</html>