<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Copy-paste sebagian besar style dari login kamu */
        body { background: linear-gradient(to bottom, #1e3a8a 38vh); font-family: 'Poppins', sans-serif; }
        /* ... sisanya sama seperti login */
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
            }
            .container {
                border-radius: 0px;
                overflow: hidden;
                margin: 0px auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.15);
                position: relative;
                z-index: 10;
                background: #f5f5f5;
            }
        }
        .container {
            max-width: 480px;
            margin: 0 auto;
            background: white;
            min-height: 100vh;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo-wrapper">
            <h1 class="logo-text">Lupa Password</h1>
            <img src="{{ asset('images/SpoorGo.png') }}" alt="SpoorGo" class="logo-img">
        </div>
    </div>

    <div class="form-section">
        <div class="form-wrapper">
            <h2 class="title">Reset Password</h2>

            @if (session('status'))
                <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:12px; margin-bottom:20px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="input-group">
                    <input type="email" name="email" class="input-field" placeholder="Email" 
                           value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span style="color:#ef4444; font-size:13px; margin-top:6px; display:block;">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn-signin">
                    Kirim Link Reset Password
                </button>
            </form>

            <p class="footer-text">
                <a href="{{ route('login') }}">← Kembali ke Login</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>