<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Reset and Base */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background: white; /* Fix bottom gap on mobile */
        }


        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* HEADER SECTION */
        .header {
            height: 240px;
            flex: 0 0 auto;
            background: #153e7e; /* Matches the deep blue in image */
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-bottom: 40px; /* Space for the overlap */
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
        }

        .logo-illust {
            width: 220px; /* Adjust based on actual image ratio */
            max-width: 100%; /* Responsive safety */
            height: auto;
            margin-top: 20px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
            animation: keretaMasukLoop 5s ease-out infinite;
        }

        @keyframes keretaMasukLoop {
            0% { transform: translateX(-150%) translateY(0) scale(0.5); opacity: 0; }
            20% { transform: translateX(0) translateY(0) scale(1); opacity: 1; }
            60% { transform: translateX(0) translateY(0) scale(1); opacity: 1; }
            100% { transform: translateX(250%) translateY(-50px) scale(2.5); opacity: 1; } /* Exit Right + Up */
        }

        /* FORM CARD SECTION */
        .form-card {
            background: white;
            border-radius: 30px 30px 0 0; /* Rounded corners restored */
            padding: 30px 24px;
            flex: 1;
            width: 100%;
            position: relative;
            z-index: 10;
        }

        .welcome-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #1f2937; /* Dark Gray */
            margin-bottom: 24px;
        }

        /* INPUTS */
        .input-group {
            margin-bottom: 20px;
            position: relative; /* For icon positioning */
        }
        
        .toggle-password {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            z-index: 5;
        }

        .input-field {
            width: 100%;
            height: 52px;
            border: 1px solid #d1d5db;
            border-radius: 30px; /* Highly rounded as in image */
            padding: 0 48px 0 24px; /* Extra padding right for icon */
            font-size: 15px;
            color: #374151;
            transition: border-color 0.2s;
        }
        .input-field:focus {
            outline: none;
            border-color: #f97316; /* Orange focus */
        }
        .input-field::placeholder {
            color: #9ca3af;
        }

        /* OPTIONS (Remember / Forgot) */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 13px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            cursor: pointer;
        }
        .custom-checkbox {
            width: 18px; height: 18px;
            border: 1px solid #d1d5db;
            border-radius: 4px; /* Square with slight radius */
            display: flex; align-items: center; justify-content: center;
        }
        input[type="checkbox"]:checked + .custom-checkbox {
            background: #f97316;
            border-color: #f97316;
        }
        input[type="checkbox"] { display: none; } /* Hide default */

        .forgot-link {
            color: #f97316;
            text-decoration: none;
        }

        /* BUTTON */
        .btn-submit {
            width: 100%;
            height: 52px;
            background: #ea580c; /* Deep Orange */
            color: white;
            border: none;
            border-radius: 12px; /* Slightly less rounded than inputs based on image */
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(234, 88, 12, 0.2);
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: #c2410c;
        }

        /* DIVIDER */
        .divider {
            position: relative;
            text-align: center;
            margin: 24px 0;
            color: #9ca3af;
            font-size: 12px;
        }
        .divider::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0;
            height: 1px; background: #e5e7eb;
        }
        .divider span {
            background: white; padding: 0 16px; position: relative;
        }

        /* SOCIALS */
        .social-row {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 24px;
        }
        .social-icon {
            font-size: 28px;
            color: #1f2937;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .social-icon:hover { transform: scale(1.1); color: #f97316; }
        .social-icon.google { color: #DB4437; }
        .social-icon.facebook { color: #4267B2; }
        .social-icon.apple { color: #000; }

        /* FOOTER */
        .footer-text {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }
        .footer-text a {
            color: #ea580c;
            font-weight: 600;
            text-decoration: none;
        }
        /* Desktop Enhancements */
        @media (min-width: 768px) {
            body {
                background-color: #f3f4f6;
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
                overflow: hidden; /* Lock body scroll */
            }
            .container {
                max-width: 480px;
                margin: 0 auto;
                box-shadow: 0 0 50px rgba(0,0,0,0.5);
                height: 100vh; /* Fixed height match viewport */
                min-height: 0; /* Override generic min-height */
                overflow-y: auto; /* Internal scroll */
                position: relative;
                scrollbar-width: none; /* Firefox */
                -ms-overflow-style: none; /* IE/Edge */
                background: #153e7e; /* Blue background for rounded corners reveal */
            }
            .container::-webkit-scrollbar {
                display: none; /* Chrome/Safari */
            }
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- Blue Header Area -->
    <div class="header">
        <a href="/" class="back-btn">
            <i class="fas fa-chevron-left"></i> Back
        </a>
        
        <!-- Illustration -->
        <div class="logo-wrapper">
            <!-- Using existing asset, assuming it works as the illustration -->
            <img src="{{ asset('images/SpoorGo.png') }}" class="logo-illust" alt="SpoorGo Train">
        </div>
    </div>

    <!-- White Form Area -->
    <div class="form-card">
        <h2 class="welcome-title">Welcome Back</h2>

        @if(session('status'))
            <div class="alert alert-info" style="background: #e0f2fe; border: 1px solid #0ea5e9; color: #0369a1; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px;">
                {{ session('status') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" style="background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success" style="background: #f0fdf4; border: 1px solid #22c55e; color: #15803d; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- Username or Email -->
            <div class="input-group">
                <input type="text" name="username" class="input-field" placeholder="Username or Email" value="{{ old('username') }}" required>
                @error('username')
                    <span style="color: #ef4444; font-size: 12px; margin-left: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="input-group" x-data="{ show: false }">
                <input :type="show ? 'text' : 'password'" name="password" class="input-field" placeholder="Password" required>
                <i class="fas toggle-password" :class="show ? 'fa-eye-slash' : 'fa-eye'" @click="show = !show"></i>
                @error('password')
                    <span style="color: #ef4444; font-size: 12px; margin-left: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Options -->
            <div class="options-row">
                <!-- 'Remember Me' removed as requested -->
                <a href="{{ route('password.forgot') }}" class="forgot-link">Forgot Password?</a>
            </div>

            <!-- Button -->
            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <!-- Social Sign Up -->
        <div class="divider"><span>Sign Up With</span></div>

        <div class="social-row">
            <i class="fab fa-facebook social-icon facebook"></i>
            <a href="{{ route('google.start') }}" style="text-decoration:none;"><i class="fab fa-google social-icon google"></i></a>
            <i class="fab fa-apple social-icon apple"></i>
        </div>

        <div class="footer-text">
            Don't have an account? <a href="{{ route('register') }}">Sign Up</a>
        </div>
    </div>

</div>

</body>
</html>