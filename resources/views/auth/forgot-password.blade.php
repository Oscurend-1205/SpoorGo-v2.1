<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPOORGO! - Forgot Password</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* RESET & BASE - SAMA DENGAN LOGIN */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background: white;
        }

        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* HEADER SECTION - SAMA DENGAN LOGIN */
        .header {
            height: 40vh;
            flex: 0 0 auto;
            background: #153e7e;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-bottom: 40px;
        }
        
        .back-btn {
            position: absolute;
            top: 24px;
            left: 24px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 20;
        }

        .logo-illust {
            width: 220px;
            max-width: 100%;
            height: auto;
            margin-top: 20px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
            animation: keretaMasukLoop 5s ease-out infinite;
        }

        @keyframes keretaMasukLoop {
            0% { transform: translateX(-150%) translateY(0) scale(0.5); opacity: 0; }
            20% { transform: translateX(0) translateY(0) scale(1); opacity: 1; }
            60% { transform: translateX(0) translateY(0) scale(1); opacity: 1; }
            100% { transform: translateX(250%) translateY(-50px) scale(2.5); opacity: 1; }
        }

        /* FORM CARD SECTION - SAMA DENGAN LOGIN */
        .form-card {
            background: white;
            border-radius: 30px 30px 0 0;
            padding: 40px 32px;
            flex: 1;
            width: 100%;
            position: relative;
            z-index: 10;
        }

        .welcome-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .sub-title {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        /* INPUTS - UKURAN SAMA DENGAN LOGIN */
        .input-group {
            margin-bottom: 20px;
        }

        .input-field {
            width: 100%;
            height: 52px;
            border: 1px solid #d1d5db;
            border-radius: 30px;
            padding: 0 24px;
            font-size: 15px;
            color: #374151;
            transition: border-color 0.2s;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #f97316;
        }

        /* ALERTS */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
        }
        .alert-error { background: #fee2e2; color: #b91c1c; }
        .alert-success { background: #dcfce7; color: #15803d; }

        /* BUTTON - SAMA DENGAN LOGIN */
        .btn-submit {
            width: 100%;
            height: 52px;
            background: #ea580c;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(234, 88, 12, 0.2);
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background: #c2410c;
        }

        .footer-text {
            text-align: center;
            margin-top: 32px;
            font-size: 13px;
            color: #6b7280;
        }
        
        .footer-text a {
            color: #ea580c;
            font-weight: 600;
            text-decoration: none;
        }

        /* DESKTOP ENHANCEMENTS - COPY PASTE DARI LOGIN ANDA */
        @media (min-width: 768px) {
            body {
                background-color: #f3f4f6;
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
                overflow: hidden;
            }
            .container {
                max-width: 480px;
                margin: 0 auto;
                box-shadow: 0 0 50px rgba(0,0,0,0.5);
                height: 100vh;
                min-height: 0;
                overflow-y: auto;
                position: relative;
                scrollbar-width: none;
                -ms-overflow-style: none;
                background: #153e7e;
            }
            .container::-webkit-scrollbar {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="header">
        <a href="{{ route('login') }}" class="back-btn">
            <i class="fas fa-chevron-left"></i> Back
        </a>
        
        <div class="logo-wrapper">
            <img src="{{ asset('images/SpoorGo.png') }}" class="logo-illust" alt="SpoorGo Train">
        </div>
    </div>

    <div class="form-card">
        <h2 class="welcome-title">Forgot Password</h2>
        <p class="sub-title">Enter your email and we'll send you an OTP code to reset your password.</p>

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

        <form action="{{ route('password.otp.send') }}" method="POST">
            @csrf
            
            <div class="input-group">
                <input type="email" name="email" class="input-field" placeholder="Email Address" value="{{ old('email') }}" required autofocus>
            </div>

            <button type="submit" class="btn-submit">
                Send OTP Code <i class="fas fa-paper-plane" style="font-size: 14px;"></i>
            </button>
        </form>

        <div class="footer-text">
            Remember your password? <a href="{{ route('login') }}">Sign In</a>
        </div>
    </div>

</div>

</body>
</html>