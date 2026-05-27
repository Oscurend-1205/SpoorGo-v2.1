<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPOORGO! - New Password</title>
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

        /* HEADER SECTION - Konsisten SpoorGo Blue */
        .header {
            height: 40vh; flex: 0 0 auto; background: #153e7e; 
            position: relative; display: flex; flex-direction: column; 
            align-items: center; justify-content: center; padding-bottom: 40px;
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

        /* FORM CARD SECTION - White Rounded Card */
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
            margin-bottom: 32px;
        }

        /* INPUTS - UKURAN SAMA DENGAN LOGIN */
        .input-group { margin-bottom: 20px; position: relative; }
        
        .input-field {
            width: 100%; height: 52px; border: 1px solid #d1d5db;
            border-radius: 30px; padding: 0 48px 0 24px; font-size: 15px;
            color: #374151; transition: border-color 0.2s;
        }
        
        .input-field:focus { outline: none; border-color: #f97316; }

        .toggle-password {
            position: absolute; right: 20px; top: 50%;
            transform: translateY(-50%); color: #9ca3af;
            cursor: pointer; z-index: 5;
        }

        /* ALERTS */
        .alert-error { 
            background: #fee2e2; color: #b91c1c; padding: 12px 16px; 
            border-radius: 12px; margin-bottom: 20px; font-size: 12px;
            display: flex; align-items: center; gap: 8px;
        }

        /* BUTTON - SAMA DENGAN LOGIN */
        .btn-submit {
            width: 100%; height: 52px; background: #ea580c;
            color: white; border: none; border-radius: 12px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            box-shadow: 0 2px 4px rgba(234, 88, 12, 0.2);
            transition: background 0.2s; margin-top: 10px;
        }

        .btn-submit:hover { background: #c2410c; }

        /* DESKTOP ENHANCEMENTS */
        @media (min-width: 768px) {
            body {
                background-color: #f3f4f6;
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover; background-attachment: fixed; overflow: hidden;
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
        <div class="logo-wrapper">
            <img src="{{ asset('images/SpoorGo.png') }}" class="logo-illust" alt="SpoorGo Train">
        </div>
    </div>

    <div class="form-card">
        <h2 class="welcome-title">Set New Password</h2>
        <p class="sub-title">Your password must be at least 6 characters long.</p>

        @if($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.reset.submit') }}" method="POST">
            @csrf
            
            <div class="input-group" x-data="{ show: false }">
                <input :type="show ? 'text' : 'password'" name="password" 
                       class="input-field" placeholder="New Password" required minlength="6">
                <i class="fas toggle-password" :class="show ? 'fa-eye-slash' : 'fa-eye'" @click="show = !show"></i>
            </div>

            <div class="input-group" x-data="{ show: false }">
                <input :type="show ? 'text' : 'password'" name="password_confirmation" 
                       class="input-field" placeholder="Confirm New Password" required minlength="6">
                <i class="fas toggle-password" :class="show ? 'fa-eye-slash' : 'fa-eye'" @click="show = !show"></i>
            </div>

            <button type="submit" class="btn-submit">Reset Password</button>
        </form>
    </div>

</div>

</body>
</html>