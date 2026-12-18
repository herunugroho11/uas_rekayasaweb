<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SeminarKu')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #333;
        }

        .navbar {
            background: #243b6b;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-menu a:hover {
            color: #ffc857;
        }

        .logout-btn {
            background: #e74c3c;
            border: none;
            color: white;
            padding: 9px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 30px auto;
            min-height: 70vh;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .alert {
            padding: 13px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        footer {
            text-align: center;
            padding: 22px;
            background: #243b6b;
            color: white;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .container {
                width: 92%;
            }

            .nav-menu {
                gap: 12px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">SeminarKu</a>

        <div class="nav-menu">
            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('kategori.index') }}">Kategori</a>
                    <a href="{{ route('event.index') }}">Kelola Event</a>
                @else
                    <a href="{{ route('peserta.dashboard') }}">Dashboard</a>
                @endif

                <span>{{ Auth::user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="container">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="content-card">
            @yield('content')
        </div>

    </main>

    <footer>
        &copy; {{ date('Y') }} SeminarKu - Sistem Informasi Seminar
    </footer>

    @stack('scripts')
</body>
</html>