@extends('layouts.app')

@section('title', 'Dashboard Peserta - SeminarKu')

@section('content')

<style>
    .welcome {
        padding: 15px 5px 25px;
        margin-bottom: 25px;
    }

    .welcome h1 {
        color: #243b6b;
        margin-bottom: 12px;
    }

    .role {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
        margin: 10px 0;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 35px;
    }

    .card {
        background: #f8fafc;
        padding: 22px;
        border-radius: 10px;
        border-left: 5px solid #243b6b;
        color: #333;
    }

    .card h3 {
        color: #243b6b;
        margin-bottom: 12px;
    }

    .card p {
        font-size: 14px;
        line-height: 1.6;
    }

    .card a {
        display: inline-block;
        margin-top: 12px;
        padding: 9px 15px;
        background: #243b6b;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
    }

    .seminar-section {
        background: white;
        padding: 22px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
    }

    .seminar-section h2 {
        color: #243b6b;
        margin-bottom: 18px;
    }

    .seminar-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }

    .seminar-item {
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 18px;
    }

    .seminar-item h3 {
        color: #243b6b;
        margin-bottom: 10px;
    }

    .seminar-item p {
        font-size: 14px;
        margin: 7px 0;
    }

    .status {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        margin-top: 8px;
    }

    .loading, .empty, .error {
        padding: 18px;
        text-align: center;
        border-radius: 8px;
        background: #f8fafc;
    }

    .error {
        color: #b91c1c;
        background: #fee2e2;
    }
</style>

<div class="welcome">
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

    <p>Selamat datang di sistem informasi pendaftaran seminar SeminarKu.</p>

    <span class="role">Peserta</span>

    <p>Email: {{ Auth::user()->email }}</p>
</div>

<div class="cards">
    <div class="card">
        <h3>Daftar Seminar</h3>
        <p>Lihat berbagai seminar yang tersedia dan lakukan pendaftaran.</p>
        <a href="{{ route('peserta.pendaftaran.index') }}">Lihat Seminar</a>
    </div>

    <div class="card">
        <h3>Seminar Saya</h3>
        <p>Lihat daftar seminar yang sudah Anda ikuti dan kode tiketnya.</p>
        <a href="{{ route('peserta.seminar.saya') }}">Lihat Riwayat</a>
    </div>

    <div class="card">
        <h3>Pembayaran</h3>
        <p>Periksa status pembayaran seminar yang telah Anda daftarkan.</p>
        <a href="{{ route('peserta.seminar.saya') }}">Periksa Pembayaran</a>
    </div>

    <div class="card">
        <h3>Tiket Seminar</h3>
        <p>Lihat kode tiket sebagai bukti pendaftaran seminar.</p>
        <a href="{{ route('peserta.seminar.saya') }}">Lihat Tiket</a>
    </div>
</div>

<div class="seminar-section">
    <h2>Seminar Tersedia</h2>

    <div id="loading-seminar" class="loading">
        Sedang mengambil data seminar...
    </div>

    <div id="error-seminar" class="error" style="display:none;"></div>

    <div id="daftar-seminar" class="seminar-list"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const loading = document.getElementById('loading-seminar');
    const error = document.getElementById('error-seminar');
    const daftar = document.getElementById('daftar-seminar');

    fetch('/api/v1/events', {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(function (response) {
        if (!response.ok) {
            throw new Error('Gagal mengambil data seminar dari server.');
        }

        return response.json();
    })
    .then(function (hasil) {
        loading.style.display = 'none';

        if (!hasil.success || !hasil.data || hasil.data.length === 0) {
            daftar.innerHTML = '<div class="empty">Belum ada seminar yang tersedia.</div>';
            return;
        }

        hasil.data.forEach(function (seminar) {
            const kartu = document.createElement('div');
            kartu.className = 'seminar-item';

            const judul = document.createElement('h3');
            judul.textContent = seminar.nama_event || 'Seminar';

            const kategori = document.createElement('p');
            kategori.textContent = 'Kategori: ' +
                (seminar.kategori ? seminar.kategori.nama_kategori : '-');

            const lokasi = document.createElement('p');
            lokasi.textContent = 'Lokasi: ' + (seminar.lokasi || '-');

            const tanggal = document.createElement('p');
            tanggal.textContent = 'Tanggal: ' + (seminar.tanggal_mulai || '-');

            const harga = document.createElement('p');
            harga.textContent = 'Harga tiket: Rp ' +
                Number(seminar.harga_tiket || 0).toLocaleString('id-ID');

            const status = document.createElement('span');
            status.className = 'status';
            status.textContent = seminar.status || '-';

            kartu.appendChild(judul);
            kartu.appendChild(kategori);
            kartu.appendChild(lokasi);
            kartu.appendChild(tanggal);
            kartu.appendChild(harga);
            kartu.appendChild(status);

            daftar.appendChild(kartu);
        });
    })
    .catch(function (kesalahan) {
        loading.style.display = 'none';
        error.style.display = 'block';
        error.textContent = kesalahan.message;
    });
});
</script>

@endsection