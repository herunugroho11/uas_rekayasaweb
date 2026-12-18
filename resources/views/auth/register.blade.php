@extends('layouts.app')

@section('title', 'Daftar - SeminarKu')

@section('content')

<style>
    .register-wrapper {
        max-width: 450px;
        margin: 20px auto;
    }

    .register-logo {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #243b6b;
        margin-bottom: 8px;
    }

    .register-subtitle {
        text-align: center;
        color: #64748b;
        margin-bottom: 25px;
    }

    .register-form label {
        display: block;
        margin: 14px 0 7px;
        font-weight: bold;
        color: #334155;
    }

    .register-form input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 15px;
    }

    .register-button {
        width: 100%;
        padding: 13px;
        margin-top: 22px;
        border: none;
        border-radius: 7px;
        background: #243b6b;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
    }

    .register-button:hover {
        background: #1a2d52;
    }

    .register-link {
        text-align: center;
        margin-top: 22px;
    }

    .register-link a {
        color: #243b6b;
        text-decoration: none;
        font-weight: bold;
    }
</style>

<div class="register-wrapper">

    <div class="register-logo">SeminarKu</div>

    <div class="register-subtitle">
        Buat akun untuk mulai mengikuti seminar
    </div>

    <form action="{{ url('/register') }}" method="POST" class="register-form">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text"
               name="name"
               value="{{ old('name') }}"
               placeholder="Masukkan nama lengkap"
               required>

        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email"
               required>

        <label>Nomor HP</label>
        <input type="text"
               name="no_hp"
               value="{{ old('no_hp') }}"
               placeholder="Contoh: 081234567890"
               maxlength="20"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Minimal 8 karakter"
               required>

        <label>Konfirmasi Password</label>
        <input type="password"
               name="password_confirmation"
               placeholder="Ulangi password"
               required>

        <button type="submit" class="register-button">
            Daftar Sekarang
        </button>
    </form>

    <div class="register-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </div>

</div>

@endsection
