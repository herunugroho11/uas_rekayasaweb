@extends('layouts.app')

@section('title', 'Login - SeminarKu')

@section('content')

<style>
    .login-wrapper {
        max-width: 430px;
        margin: 20px auto;
    }

    .login-logo {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #243b6b;
        margin-bottom: 8px;
    }

    .login-subtitle {
        text-align: center;
        color: #64748b;
        margin-bottom: 25px;
    }

    .login-form label {
        display: block;
        margin: 15px 0 7px;
        font-weight: bold;
    }

    .login-form input {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 15px;
    }

    .login-button {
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

    .login-button:hover {
        background: #1a2d52;
    }

    .login-link {
        text-align: center;
        margin-top: 22px;
    }

    .login-link a {
        color: #243b6b;
        text-decoration: none;
        font-weight: bold;
    }
</style>

<div class="login-wrapper">

    <div class="login-logo">SeminarKu</div>

    <div class="login-subtitle">
        Masuk untuk mengelola dan mengikuti seminar
    </div>

    <form action="{{ url('/login') }}" method="POST" class="login-form">
        @csrf

        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Masukkan password"
               required>

        <button type="submit" class="login-button">Masuk</button>
    </form>

    <div class="login-link">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

</div>

@endsection