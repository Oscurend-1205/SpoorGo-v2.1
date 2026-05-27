<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - SpoorGo</title>
    <meta name="theme-color" content="#ff6b35">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #ff6b35;
            --gray-100: #f5f5f5;
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-100);
            color: var(--gray-900);
            min-height: 100vh;
        }

        .app-container {
            max-width: 480px;
            margin: 0 auto;
            background: white;
            min-height: 100vh;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
            padding-bottom: 100px;
            overflow: hidden;
        }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255,255,255,0.5), rgba(255,255,255,0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
            }
            .app-container {
                margin: 20px auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            }
        }

        /* Header tanpa background biru - sama seperti Account Detail terbaru */
        .header-spacer {
            height: 80px;
        }

        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            max-width: 480px;
            margin: 0 auto;
            padding: 24px 20px 0;
            display: flex;
            align-items: center;
            gap: 16px;
            background: white;
            z-index: 20;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

    

        .title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }

        .main {
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 32px 0 8px;
            color: var(--gray-900);
        }

        .info-text {
            font-size: 14px;
            color: var(--gray-500);
            margin-bottom: 32px;
            line-height: 1.5;
        }

        /* Input Field - persis seperti screenshot */
        .input-group {
            margin-bottom: 20px;
        }
        .input-label {
            font-size: 14px;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-weight: 600;
        }
        .input-wrapper {
            position: relative;
        }
        .input-field {
            width: 100%;
            padding: 16px 48px 16px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .input-field:focus {
            outline: none;
            border-color: var(--primary);
        }
        .eye-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            font-size: 18px;
            cursor: pointer;
        }

        /* Next Button */
        .next-btn {
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 16px;
            font-weight: 700;
            width: 100%;
            margin-top: 40px;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: #ffffff;
            padding: 8px 0;
            z-index: 9999;
            max-width: 480px;
            margin: 0 auto;
            border-top: 1px solid #f3f4f6;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.03);
        }
        .nav-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            color: #9ca3af;
        }
        .nav-btn .icon { font-size: 20px; }
        .nav-btn span { font-size: 10px; font-weight: 500; }
        .nav-btn.active { color: #1f2937; }
        .nav-btn.active .icon { color: var(--primary); }
    </style>
</head>
<body>
<div class="app-container">

    <!-- Spacer untuk top bar -->
    <div class="header-spacer"></div>

    <!-- Top bar fixed - back button + title -->
    <div class="top-bar">
        <a href="javascript:history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="title">Change Password</h2>
    </div>

    <!-- Main Content -->
    <main class="main">

        <div class="section-title">Change Password</div>
        <div class="info-text">
            Do not share your password with anyone for the security of your data.
        </div>

        <!-- Current Password -->
        <div class="input-group">
            <div class="input-label">Current Password</div>
            <div class="input-wrapper">
                <input type="password" class="input-field" placeholder="Enter Password" id="current-password">
                <i class="fas fa-eye-slash eye-icon" onclick="togglePassword('current-password')"></i>
            </div>
        </div>

        <!-- New Password -->
        <div class="input-group">
            <div class="input-label">New Password</div>
            <div class="input-wrapper">
                <input type="password" class="input-field" placeholder="Enter New Password" id="new-password">
                <i class="fas fa-eye-slash eye-icon" onclick="togglePassword('new-password')"></i>
            </div>
        </div>

        <!-- Repeat New Password -->
        <div class="input-group">
            <div class="input-label">Repeat New Password</div>
            <div class="input-wrapper">
                <input type="password" class="input-field" placeholder="Re-enter New Password" id="repeat-password">
                <i class="fas fa-eye-slash eye-icon" onclick="togglePassword('repeat-password')"></i>
            </div>
        </div>

        <!-- Next Button -->
        <button class="next-btn">NEXT</button>

    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('home') }}" class="nav-btn">
            <i class="fas fa-house icon"></i>
            <span>Home</span>
        </a>
        <a href="#" class="nav-btn">
            <i class="fas fa-train icon"></i>
            <span>Train</span>
        </a>
        <a href="#" class="nav-btn">
            <div style="background: #e5e7eb; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1f2937;">
                <i class="fas fa-percent" style="font-size: 12px;"></i>
            </div>
            <span>Promotion</span>
        </a>
        <a href="#" class="nav-btn">
            <i class="fas fa-receipt icon"></i>
            <span>My Ticket</span>
        </a>
        <a href="{{ route('profile') }}" class="nav-btn active">
            <i class="fas fa-user icon"></i>
            <span>Profile</span>
        </a>
    </nav>
</div>

@livewireScripts
<script>
    // Fungsi toggle show/hide password
    function togglePassword(id) {
        const field = document.getElementById(id);
        const icon = field.nextElementSibling;
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        } else {
            field.type = "password";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        }
    }

    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js');
    }
</script>
</body>
</html>