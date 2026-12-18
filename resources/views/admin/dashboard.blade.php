
@extends('layouts.app')

@section('title', 'Dashboard Admin - SeminarKu')

@section('content')

<style>
    .welcome {
        padding: 10px 5px 25px;
        margin-bottom: 25px;
    }

    .welcome h1 {
        color: #243b6b;
        margin-bottom: 12px;
    }

    .role {
        display: inline-block;
        background: #dbeafe;
        color: #1d4ed8;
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
    }

    .card {
        display: block;
        background: #f8fafc;
        padding: 25px;
        border-radius: 10px;
        border-left: 5px solid #243b6b;
        text-decoration: none;
        color: #333;
        transition: 0.2s;
    }

    .card:hover {
        background: #eaf0ff;
        transform: translateY(-3px);
    }

    .card h3 {
        color: #243b6b;
        margin-bottom: 12px;
    }

    .card p {
        font-size: 14px;
        line-height: 1.6;
    }
</style>

<div class="welcome">
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

    <p>Anda berhasil masuk ke halaman administrator SeminarKu.</p>

    <span class="role">Administrator</span>

    <p>Email: {{ Auth::user()->email }}</p>
</div>

<div class="cards">

    <a href="{{ route('kategori.index') }}" class="card">
        <h3>Kelola Kategori</h3>
        <p>Mengelola kategori seminar yang tersedia di dalam sistem.</p>
    </a>

    <a href="{{ route('event.index') }}" class="card">
        <h3>Kelola Event</h3>
        <p>Mengelola informasi, jadwal, lokasi, dan kuota seminar.</p>
    </a>

    <a href="{{ route('admin.peserta.index') }}" class="card">
        <h3>Data Peserta</h3>
        <p>Melihat informasi peserta yang telah mendaftar seminar.</p>
    </a>

    <a href="{{ route('admin.pembayaran.index') }}" class="card">
        <h3>Verifikasi Pembayaran</h3>
        <p>Mengelola dan memeriksa bukti pembayaran peserta.</p>
    </a>

</div>

@endsection
