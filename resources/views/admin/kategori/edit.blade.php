<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori - SeminarKu</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;padding:30px;color:#263248}
        .container{max-width:650px;margin:auto;background:white;padding:30px;border-radius:12px}
        label{display:block;margin:18px 0 8px;font-weight:bold}
        input,textarea{width:100%;box-sizing:border-box;padding:12px;border:1px solid #ccd3df;border-radius:6px}
        textarea{height:120px}
        .btn{display:inline-block;margin-top:20px;padding:11px 18px;background:#3157a4;color:white;border:0;border-radius:6px;text-decoration:none;cursor:pointer}
        .back{background:#64748b}.error{color:#c62828;margin-top:5px}
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Kategori Seminar</h1>
    <p>Perbarui informasi kategori seminar.</p>

    <form action="{{ route('kategori.update',$kategori_event->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ old('nama_kategori',$kategori_event->nama_kategori) }}">
        @error('nama_kategori')<div class="error">{{ $message }}</div>@enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ old('deskripsi',$kategori_event->deskripsi) }}</textarea>
        @error('deskripsi')<div class="error">{{ $message }}</div>@enderror

        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('kategori.index') }}" class="btn back">Kembali</a>
    </form>
</div>
</body>
</html>