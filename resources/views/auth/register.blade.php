<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Register | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Shared Styles from Login */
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

        /* HEADER SECTION */
        .header {
            flex: 0 0 auto; /* Allow growth if needed but keep minimal structure */
            min-height: 200px;
            height: 240px;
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
        }

        .logo-illust {
            width: 320px; 
            height: auto;
            max-width: 100%;
            animation: keretaMasukLoop 5s ease-out infinite;
            margin-top: 20px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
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
            border-radius: 30px 30px 0 0;
            padding: 30px 24px;
            flex: 1; /* Take remaining space */
            width: 100%;
            position: relative;
            z-index: 10;
        }

        .welcome-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #1f2937; 
            margin-bottom: 20px;
        }

        /* INPUTS */
        .input-group {
            margin-bottom: 12px;
            position: relative;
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
            border-radius: 30px; 
            padding: 0 48px 0 24px; /* Space for icon */
            font-size: 14px;
            color: #374151;
            transition: border-color 0.2s;
        }
        .input-field:focus {
            outline: none;
            border-color: #f97316; 
        }
        .input-field::placeholder {
            color: #9ca3af;
        }

        /* BUTTON */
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
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: #c2410c;
        }

        /* DIVIDER */
        .divider {
            position: relative;
            text-align: center;
            margin: 20px 0;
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
            margin-bottom: 16px;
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
            padding-bottom: 24px;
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
                background-size: cover; background-position: center; background-attachment: fixed;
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
        <a href="{{ route('login') }}" class="back-btn">
            <i class="fas fa-chevron-left"></i> Back
        </a>
        
        <!-- Illustration -->
        <div class="logo-wrapper">
            <img src="{{ asset('images/SpoorGo.png') }}" class="logo-illust" alt="SpoorGo Train">
        </div>
    </div>

    <!-- White Form Area -->
    <div class="form-card">
        <h2 class="welcome-title">Create Account</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <!-- Username -->
            <div class="input-group">
                <input type="text" name="username" class="input-field" placeholder="Username" value="{{ old('username') }}" required>
                @error('username')
                    <span style="color: #ef4444; font-size: 11px; margin-left: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Full Name -->
            <div class="input-group">
                <input type="text" name="full_name" class="input-field" placeholder="Full Name" value="{{ old('full_name') }}" required>
                @error('full_name')
                    <span style="color: #ef4444; font-size: 11px; margin-left: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="input-group">
                <input type="email" name="email" class="input-field" placeholder="Email" value="{{ old('email') }}" required>
                @error('email')
                    <span style="color: #ef4444; font-size: 11px; margin-left: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Phone (Optional, keeping as per old file) -->
            <div class="input-group">
                <input type="text" name="phone" class="input-field" placeholder="Phone Number (Optional)" value="{{ old('phone') }}">
                @error('phone')
                    <span style="color: #ef4444; font-size: 11px; margin-left: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="input-group" x-data="{ show: false }">
                <input :type="show ? 'text' : 'password'" name="password" class="input-field" placeholder="Password" required>
                <i class="fas toggle-password" :class="show ? 'fa-eye-slash' : 'fa-eye'" @click="show = !show"></i>
                @error('password')
                    <span style="color: #ef4444; font-size: 11px; margin-left: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="input-group" x-data="{ show: false }">
                <input :type="show ? 'text' : 'password'" name="password_confirmation" class="input-field" placeholder="Confirm Password" required>
                <i class="fas toggle-password" :class="show ? 'fa-eye-slash' : 'fa-eye'" @click="show = !show"></i>
            </div>

            <!-- Button -->
            <button type="submit" class="btn-submit">Sign Up</button>
        </form>

        <!-- Social Sign Up -->
        <div class="divider"><span>Sign Up With</span></div>

        <div class="social-row">
            <i class="fab fa-facebook social-icon facebook"></i>
            <a href="{{ route('google.start') }}" style="text-decoration:none;"><i class="fab fa-google social-icon google"></i></a>
            <i class="fab fa-apple social-icon apple"></i>
        </div>

        <div class="footer-text">
            Already have an account? <a href="{{ route('login') }}">Log In</a>
        </div>
    </div>

</div>

</body>
</html>