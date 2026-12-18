<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori - SeminarKu</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;padding:30px;color:#263248}
        .container{max-width:1000px;margin:auto;background:white;padding:30px;border-radius:12px}
        table{width:100%;border-collapse:collapse;margin-top:25px}
        th,td{padding:13px;border-bottom:1px solid #ddd;text-align:left}
        th{background:#eef2f8}
        .btn{padding:9px 13px;border:0;border-radius:5px;color:white;text-decoration:none;cursor:pointer;background:#3157a4}
        .edit{background:#d99525}.delete{background:#c94343}.detail{background:#64748b}
        .alert{padding:12px;background:#e1f5e8;color:#176b37;margin:15px 0}
        .error{background:#fde8e8;color:#a52222}
        form{display:inline}
    </style>
</head>
<body>
<div class="container">
    <h1>Data Kategori Seminar</h1>
    <p>Kelola kategori seminar pada aplikasi SeminarKu.</p>

    <a href="{{ route('admin.dashboard') }}" class="btn detail">Dashboard</a>
    <a href="{{ route('kategori.create') }}" class="btn">+ Tambah Kategori</a>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $item)
                <tr>
                    <td>{{ $loop->iteration + ($kategori->currentPage()-1)*$kategori->perPage() }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->deskripsi ?: '-' }}</td>
                    <td>
                        <a href="{{ route('kategori.show',$item->id) }}" class="btn detail">Detail</a>
                        <a href="{{ route('kategori.edit',$item->id) }}" class="btn edit">Edit</a>
                        <form action="{{ route('kategori.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn delete" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center">Belum ada kategori seminar.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $kategori->links() }}
</div>
</body>
</html>