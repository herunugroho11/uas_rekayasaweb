<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kategori - SeminarKu</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;padding:30px;color:#263248}
        .container{max-width:650px;margin:auto;background:white;padding:30px;border-radius:12px}
        .info{padding:15px;background:#f1f4fa;border-radius:7px;margin:15px 0}
        .btn{display:inline-block;margin-top:15px;padding:11px 18px;background:#3157a4;color:white;border-radius:6px;text-decoration:none}
        .back{background:#64748b}
    </style>
</head>
<body>
<div class="container">
    <h1>Detail Kategori Seminar</h1>
    <div class="info">
        <strong>Nama Kategori</strong>
        <p>{{ $kategori_event->nama_kategori }}</p>
    </div>
    <div class="info">
        <strong>Deskripsi</strong>
        <p>{{ $kategori_event->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
    </div>
    <a href="{{ route('kategori.edit',$kategori_event->id) }}" class="btn">Edit</a>
    <a href="{{ route('kategori.index') }}" class="btn back">Kembali</a>
</div>
</body>
</html>