<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPOORGO! - Verify OTP</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* RESET & BASE */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; font-family: 'Poppins', sans-serif; background: white; }

        .container { min-height: 100vh; display: flex; flex-direction: column; position: relative; }

        /* HEADER SECTION - Konsisten SpoorGo */
        .header {
            height: 40vh; flex: 0 0 auto; background: #153e7e; 
            position: relative; display: flex; flex-direction: column; 
            align-items: center; justify-content: center; padding-bottom: 40px;
        }
        
        .back-btn {
            position: absolute; top: 24px; left: 24px; color: white;
            text-decoration: none; font-weight: 600; font-size: 16px;
            display: flex; align-items: center; gap: 8px; z-index: 20;
        }

        .logo-illust {
            width: 220px; max-width: 100%; height: auto; margin-top: 20px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
            animation: keretaMasukLoop 5s ease-out infinite;
        }

        @keyframes keretaMasukLoop {
            0% { transform: translateX(-150%) scale(0.5); opacity: 0; }
            20% { transform: translateX(0) scale(1); opacity: 1; }
            60% { transform: translateX(0) scale(1); opacity: 1; }
            100% { transform: translateX(250%) translateY(-50px) scale(2.5); opacity: 1; }
        }

        /* FORM CARD SECTION */
        .form-card {
            background: white; border-radius: 30px 30px 0 0;
            padding: 40px 32px; flex: 1; width: 100%;
            position: relative; z-index: 10;
        }

        .welcome-title {
            text-align: center; font-size: 24px; font-weight: 700;
            color: #1f2937; margin-bottom: 8px;
        }

        .sub-title {
            text-align: center; font-size: 13px; color: #6b7280;
            margin-bottom: 32px; line-height: 1.6;
        }

        .sub-title strong { color: #153e7e; }

        /* OTP INPUT STYLING */
        .otp-input {
            width: 100%; height: 60px; border: 2px solid #d1d5db;
            border-radius: 15px; text-align: center; font-size: 24px;
            font-weight: 700; letter-spacing: 12px; color: #153e7e;
            transition: all 0.3s ease; background: #f9fafb;
            margin-bottom: 24px;
        }

        .otp-input:focus {
            outline: none; border-color: #ea580c; background: white;
            box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.1);
        }

        /* ALERTS */
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 12px; display: flex; align-items: center; gap: 8px; }
        .alert-error { background: #fee2e2; color: #b91c1c; }
        .alert-success { background: #dcfce7; color: #15803d; }

        /* BUTTON - UKURAN SAMA DENGAN LOGIN */
        .btn-submit {
            width: 100%; height: 52px; background: #ea580c;
            color: white; border: none; border-radius: 12px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 6px rgba(234, 88, 12, 0.2);
            transition: all 0.2s; display: flex;
            align-items: center; justify-content: center; gap: 10px;
        }

        .btn-submit:hover { background: #c2410c; transform: translateY(-1px); }

        .resend-text { text-align: center; margin-top: 24px; font-size: 13px; color: #6b7280; }
        .resend-text a { color: #153e7e; font-weight: 600; text-decoration: none; }

        /* DESKTOP VIEW - SAMA DENGAN HALAMAN LAINNYA */
        @media (min-width: 768px) {
            body {
                background-color: #f3f4f6;
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover; background-position: center;
                background-attachment: fixed; overflow: hidden;
            }
            .container {
                max-width: 480px; margin: 0 auto; box-shadow: 0 0 50px rgba(0,0,0,0.5);
                height: 100vh; overflow-y: auto; scrollbar-width: none;
                background: #153e7e;
            }
            .container::-webkit-scrollbar { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <a href="{{ route('password.forgot') }}" class="back-btn">
            <i class="fas fa-chevron-left"></i> Back
        </a>
        <div class="logo-wrapper">
            <img src="{{ asset('images/SpoorGo.png') }}" class="logo-illust" alt="SpoorGo Train">
        </div>
    </div>

    <div class="form-card">
        <h2 class="welcome-title">Verify OTP</h2>
        <p class="sub-title">Enter the 6-digit code we sent to <br><strong>{{ $email }}</strong></p>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.verify.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            
            <input type="text" name="otp" class="otp-input" 
                   maxlength="6" placeholder="••••••" 
                   required autofocus autocomplete="one-time-code">

            <button type="submit" class="btn-submit">
                Verify Code <i class="fas fa-shield-alt"></i>
            </button>
        </form>

        <div class="resend-text">
            Didn't receive the code? <br>
            <a href="#">Resend New OTP</a>
        </div>
    </div>
</div>

</body>
</html>