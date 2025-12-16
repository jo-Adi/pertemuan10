<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #333334ff, #9898a2ff);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-box {
            width: 375px;
            background: white;
            border-radius: 10px;
            padding: 25px 30px;
            box-shadow: 0 8px 25px #333334ff(0, 0, 0, 0.15);
            animation: fadeUp .7s ease-out;
        }

        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .register-title {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            color: #4A4A4A;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-size: 18px;
            color: #333;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 15px;
            transition: .25s;
        }

        input:focus {
            border-color: #7A5FF0;
            box-shadow: 0 0 5px rgba(122, 95, 240, 0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background: #2bb4ddff;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            color: white;
            font-weight: 600;
            transition: .25s;
        }

        button:hover {
            background: #2bb4ddff;
        }

        .small-text {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
        }

        .small-text a {
            color: #0ca5e7ff;
            font-weight: 600;
            text-decoration: none;
        }

        .small-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="register-box">
        <h2 class="register-title">Create Account ✨</h2>

        @if (session('error'))
            <p style="color: red; text-align:center;">{{ session('error') }}</p>
        @endif

        <form action="/register" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" placeholder="Masukkan nama anda..." required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email..." required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Buat password..." required>
            </div>

            <button type="submit">Daftar</button>
        </form>

        <p class="small-text">Sudah punya akun? <a href="/login">Login</a></p>
    </div>

</body>
</html>