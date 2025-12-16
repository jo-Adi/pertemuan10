<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #333334ff, #9898a2ff);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 380px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 40px 45px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
            animation: fadeIn .6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-title {
            text-align: center;
            font-size: 30px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            color: #fff;
            font-weight: 500;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #555;
        }

        input {
            width: 100%;
            padding: 12px 40px;
            border: none;
            outline: none;
            border-radius: 12px;
            background: #2b2b2cff(255,255,255,0.9);
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2b2b2cff;
            background: linear-gradient(135deg, #2b2b2cff, #2bb4ddff);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 12px;
            transition: 0.35s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0px 8px 20px rgba(0,0,0,.25);
            opacity: 0.95;
        }

        .small-text {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #eee;
        }

        .small-text a {
            color: #fff;
            font-weight: 600;
            text-decoration: underline;
        }
    </style>

    <!-- ICONS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="login-box">

        <h2 class="login-title">Welcome Back 👋</h2>

        @if (session('error'))
            <p style="color: #ff3b3b; text-align:center; font-weight:600;">
                {{ session('error') }}
            </p>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="form-group input-icon">
                <label>Email</label>
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Masukkan email..." required>
            </div>

            <div class="form-group input-icon">
                <label>Password</label>
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Masukkan password..." required>
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="small-text">Belum punya akun? <a href="/register">Daftar</a></p>

    </div>

</body>
</html>