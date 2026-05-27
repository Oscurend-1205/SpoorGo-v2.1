<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SpoorGo</title>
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
            --gray-200: #eeeeee;
            --text: #333333;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-100);
            color: var(--text);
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
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
            }
            .app-container {
                border-radius: 0px;
                overflow: hidden;
                margin: 0px auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.15);
                position: relative;
                z-index: 10;
                background: #f5f5f5;
            }
        }

        /* Header dengan foto bukit.jpg */
        .header {
            height: 200px;
            background: url('{{ asset('images/bukit.jpg') }}') center/cover no-repeat;
            position: relative;
            padding: 24px;
            color: white;
            border-bottom-right-radius: 20px;
            border-bottom-left-radius: 20px;
        }
        .header::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.0));
            border-bottom-right-radius: 20px;
            border-bottom-left-radius: 20px;
        }

        .main {
            padding: 0 20px;
            position: relative;
            z-index: 10;
            margin-top: -60px;
        }
        .wrapper { max-width: 420px; margin: 0 auto; }

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .avatar {
            width: 70px;
            height: 70px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .user-details {
            flex: 1;
        }
        .name {
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .membership {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .membership i {
            color: #3b82f6;
            font-size: 8px;
        }
        .view-profile {
            font-size: 13px;
            color: var(--primary);
            font-weight: 600;
            margin-top: 8px;
            text-decoration: none;
            display: inline-block;
        }

        /* Upgrade Banner styles kept but markup removed (optional to keep or remove CSS) */
        .upgrade-banner {
            background: linear-gradient(135deg, #fff7ed, #fed7aa);
            border: 2px solid #fdba74;
            border-radius: 20px;
            padding: 24px 20px;
            margin: 24px 20px 0;
            text-align: center;
            box-shadow: 0 8px 20px rgba(251, 146, 60, 0.2);
        }
        .upgrade-title {
            font-size: 19px;
            font-weight: 800;
            color: #ea580c;
            margin-bottom: 10px;
        }
        .upgrade-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .upgrade-btn {
            background: white;
            color: #ea580c;
            padding: 14px 60px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            border: 2.5px solid #fdba74;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .upgrade-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        /* Menu List */
        .menu-list {
            margin-top: 20px;
            background: white;
        }
        .menu-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #f3f4f6;
            text-decoration: none;
            color: #333;
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s;
        }
        .menu-item:last-child { border-bottom: none; }
        .menu-item:hover, .menu-item:active { background: #f8fafc; }
        
        .menu-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .menu-icon {
            width: 40px;
            height: 40px;
            background: #f1f5f9;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 18px;
        }
        .menu-text {
            font-size: 15px;
            font-weight: 500;
        }
        .menu-right {
            color: #94a3b8;
        }

        /* Language Toggle */
        .toggle {
            position: relative;
            display: inline-block;
            width: 48px;
            height: 28px;
        }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: var(--primary);
        }
        input:checked + .slider:before {
            transform: translateX(20px);
        }
        .lang-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            color: #1f2937;
        }
        .lang-label span {
            color: #3b82f6;
            font-weight: 600;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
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
            justify-content: center;
            gap: 4px;
            text-decoration: none;
            color: #9ca3af;
            background: transparent;
            border: none;
            cursor: pointer;
        }
        .nav-btn .icon { 
            font-size: 20px; 
            margin-bottom: 2px; 
            transition: color 0.2s;
        }
        .nav-btn span { 
            font-size: 10px; 
            font-weight: 500; 
        }
        .nav-btn.active { 
            color: #1f2937; 
        }
        .nav-btn.active .icon {
            color: var(--primary); 
        }
    </style>
</head>
<body>
<div class="app-container">

    <!-- Header dengan foto bukit.jpg -->
    <header class="header">
        <!-- Optional content inside header -->
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="wrapper">

            <!-- Profile Card -->
            <div class="profile-card">
                <div class="avatar">
                    @php
                        $fullName = Auth::user()->Full_Name ?? 'User';
                        $nameParts = explode(' ', trim($fullName));
                        $initials = '';
                        if (count($nameParts) >= 2) {
                            $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                        } else {
                            $initials = strtoupper(substr($nameParts[0], 0, 2));
                        }
                    @endphp
                    {{ $initials }}
                </div>
                <div class="user-details">
                    <div class="name">{{ strtoupper(Auth::user()->Full_Name ?? 'User') }}</div>
                    
                    @if(Auth::user()->membership_type === 'Premium')
                         <div class="membership" style="color: #ea580c; font-weight: 600;">
                            <i class="fas fa-crown" style="color: #ea580c;"></i> Premium Member
                        </div>
                    @else
                        <div class="membership"><i class="fas fa-circle"></i> Basic Member</div>
                    @endif

                    <a href="{{ route('profile.detail') }}" class="view-profile">View Profile</a>
                </div>
            </div>

            <!-- Upgrade Banner removed here -->

            <!-- Menu List -->
            <div class="menu-list">
                <a href="{{ route('profile.change-password') }}" class="menu-item">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-key"></i></div>
                        <div class="menu-text">Change Password</div>
                    </div>
                    <i class="fas fa-chevron-right menu-right"></i>
                </a>

                <a href="{{ route('profile.member') }}" class="menu-item">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-star"></i></div>
                        <div class="menu-text">Member Benefit</div>
                    </div>
                    <i class="fas fa-chevron-right menu-right"></i>
                </a>

                <a href="{{ route('spoor.track') }}" class="menu-item">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-map-location-dot"></i></div>
                        <div class="menu-text">SpoorTrack</div>
                    </div>
                    <i class="fas fa-chevron-right menu-right"></i>
                </a>

                <a href="#" class="menu-item">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-credit-card"></i></div>
                        <div class="menu-text">My Payment Method</div>
                    </div>
                    <i class="fas fa-chevron-right menu-right"></i>
                </a>

                <a href="#" class="menu-item">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-question-circle"></i></div>
                        <div class="menu-text">Help Center</div>
                    </div>
                    <i class="fas fa-chevron-right menu-right"></i>
                </a>

                <!-- Language Toggle -->
                <div class="menu-item">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-globe"></i></div>
                        <div class="lang-label">Language <span id="lang-text">EN</span></div>
                    </div>
                    <label class="toggle">
                        <input type="checkbox" checked onclick="toggleLang(this)">
                        <span class="slider"></span>
                    </label>
                </div>

                <a href="{{ route('logout') }}" class="menu-item" onclick="event.preventDefault(); if(confirm('Are you sure want to logout?')) document.getElementById('logout-form').submit();">
                    <div class="menu-left">
                        <div class="menu-icon"><i class="fas fa-sign-out-alt"></i></div>
                        <div class="menu-text">Logout</div>
                    </div>
                    <i class="fas fa-chevron-right menu-right"></i>
                </a>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>

        </div>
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
        <a href="{{ route('promotion') }}" class="nav-btn">
            <div style="background: #e5e7eb; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1f2937;">
                <i class="fas fa-percent" style="font-size: 12px;"></i>
            </div>
            <span>Promotion</span>
        </a>
        <a href="{{ route('myticket') }}" class="nav-btn">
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
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js');
    }

    function toggleLang(checkbox) {
        document.getElementById('lang-text').innerText = checkbox.checked ? 'EN' : 'ID';
        // Implement actual language switch logic here if needed
    }
</script>
</body>
</html>
