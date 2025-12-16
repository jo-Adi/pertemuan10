<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #2e2e2fff;
            display: flex;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #2e2e2fff, #c8c6cbff);
            padding: 30px 20px;
            color: white;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 22px;
            text-align: center;
            margin-bottom: 35px;
        }

        .menu a {
            display: block;
            color: white;
            padding: 12px 15px;
            margin-bottom: 10px;
            text-decoration: none;
            font-size: 15px;
            border-radius: 10px;
            transition: 0.25s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(232, 220, 244, 0.59);
        }

        .main {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
            min-height: 100vh;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .logout-btn {
            width: 100%;
            padding: 10px;
            background: #09b3e2d5;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: .25s;
        }

        .logout-btn:hover {
            background: #09b3e2d5;
        }
    </style>

</head>
<body>

    <div class="sidebar">
        <h2>My Dashboard</h2>

        <div class="menu">
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
            <a href="{{ route('jurusan.index') }}" class="{{ request()->is('jurusan*') ? 'active' : '' }}">📋 Jurusan</a>
            <a href="{{ route('mahasiswa.index') }}" class="{{ request()->is('mahasiswa*') ? 'active' : '' }}">🎓 Mahasiswa</a>
            <a href="{{ route('matakuliah.index') }}" class="{{ request()->is('matakuliah*') ? 'active' : '' }}">📘 MataKuliah</a>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">

        {{-- Greeting otomatis --}}
        <div class="card">
            @php
                date_default_timezone_set('Asia/Jakarta');
                $hour = date('H');

                if ($hour >= 4 && $hour < 12) {
                    $greet = "Selamat pagi";
                } elseif ($hour >= 12 && $hour < 15) {
                    $greet = "Selamat siang";
                } elseif ($hour >= 15 && $hour < 18) {
                    $greet = "Selamat sore";
                } else {
                    $greet = "Selamat malam";
                }
            @endphp

            <h2>{{ $greet }}, {{ session('user_name') }} 👋</h2>
            <p>Senang Melihatmu kembali King👑.</p>
        </div>

        @yield('content')
    </div>

</body>
</html>