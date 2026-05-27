<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPOORGO! - Home</title>
    <meta name="theme-color" content="#153e7e">

    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #153e7e;
            --orange: #ea580c;
            --gray-100: #f1f5f9;
            --text-main: #0f172a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }

        body {
            background: #f1f5f9;
            color: var(--text-main);
            min-height: 100vh;
        }
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }
        .app-container {
            max-width: 450px;
            margin: 0 auto;
            background: #ffffff;
            min-height: 100vh;
            position: relative;
            box-shadow: 0 0 50px rgba(21, 62, 126, 0.08);
            padding-bottom: 100px;
        }

        /* HEADER - LURUS SEPERTI KODE AWAL */
        .header {
            height: 200px;
            background: url('{{ asset('images/bukit.jpg') }}') center/cover no-repeat;
            position: relative;
            padding: 24px;
            color: white;
            /* Tanpa border-radius agar lurus */
        }
        .header::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.0));
        }
        .header-top {
            position: relative; z-index: 2;
            display: flex; justify-content: space-between; align-items: start;
        }
        .greeting-text { font-size: 16px; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .header-actions { display: flex; gap: 12px; }
        
        .icon-btn {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(4px);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 16px;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .lang-pill {
            padding: 6px 12px;
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(4px);
            border-radius: 20px;
            display: flex; align-items: center; gap: 6px;
            font-size: 12px; font-weight: 700;
            border: 1px solid rgba(255,255,255,0.3);
        }

        /* MAIN SECTION */
        .main {
            padding: 0 20px;
            position: relative;
            z-index: 10;
            margin-top: -60px;
        }

        /* MENU GRID */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 24px 0;
        }
        .menu-item {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .menu-icon-circle {
            width: 68px; height: 68px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        
        .bg-intercity { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
        .bg-local     { background: linear-gradient(135deg, #dc2626, #b91c1c); }
        .bg-commuter  { background: linear-gradient(135deg, #facc15, #eab308); }
        
        .menu-label { font-size: 13px; font-weight: 700; color: #1e293b; text-align: center; }

        /* Slider */
        .slider {
            display: flex; gap: 16px; overflow-x: auto;
            padding: 8px 0 16px; scrollbar-width: none;
        }
        .slider::-webkit-scrollbar { display: none; }
        .slide-img { width: 280px; height: 140px; border-radius: 16px; object-fit: cover; flex-shrink: 0; }
        .dest-img  { width: 150px; height: 100px; border-radius: 12px; object-fit: cover; flex-shrink: 0; }

        .section-header {
            display: flex; justify-content: space-between; align-items: center;
            margin: 32px 0 16px; font-size: 18px; font-weight: 800; color: var(--primary);
        }
        .see-all { font-size: 14px; color: var(--orange); font-weight: 700; text-decoration: none; }

        /* ==========================================
           BOTTOM NAV (TETAP SESUAI KODE BARUSAN)
        ========================================== */
        .bottom-nav {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%);
            background: #ffffff; padding: 8px 0 12px; z-index: 9999;
            width: 100%; max-width: 450px; 
            border-top: 1px solid #e2e8f0;
            display: grid; grid-template-columns: repeat(5, 1fr);
            box-shadow: 0 -4px 15px rgba(0,0,0,0.05);
        }

        .nav-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 3px; text-decoration: none; color: #94a3b8; transition: all 0.3s ease;
            position: relative;
        }

        .nav-btn:hover { color: var(--primary); transform: translateY(-3px); }
        .nav-btn.active { color: var(--primary); }
        .nav-btn .icon { font-size: 19px; }
        .nav-btn span { font-size: 9px; font-weight: 600; }

        .promo-circle {
            background: #f1f5f9; width: 24px; height: 24px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; color: #475569;
        }
        .nav-btn.active .promo-circle { background: #fff7ed; color: var(--orange); }

    </style>
</head>
<body>

<div class="app-container">

    <header class="header">
        <div class="header-top">
            <div class="greeting-text">Good Morning, Traveler</div>
            <div class="header-actions">
                <a href="{{ route('cart') }}" class="icon-btn"><i class="fas fa-shopping-bag"></i></a>
                <a href="#" class="icon-btn"><i class="fas fa-bell"></i></a>
                <div class="lang-pill">
                    <img src="https://flagcdn.com/w20/id.png" style="width:16px; border-radius:2px;">
                    ID <i class="fas fa-chevron-down" style="font-size:10px;"></i>
                </div>
            </div>
        </div>
    </header>

    <main class="main">

        <livewire:wallet-card />

        <div class="menu-grid">
            <a href="{{ route('train.intercity') }}" class="menu-item">
                <div class="menu-icon-circle bg-intercity">
                    <i class="fas fa-train"></i>
                </div>
                <span class="menu-label">Intercity</span>
            </a>
            <a href="{{ route('train.local') }}" class="menu-item">
                <div class="menu-icon-circle bg-local">
                    <i class="fas fa-train-subway"></i>
                </div>
                <span class="menu-label">Local</span>
            </a>
            <a href="{{ route('train.commuter') }}" class="menu-item">
                <div class="menu-icon-circle bg-commuter">
                    <i class="fas fa-subway"></i>
                </div>
                <span class="menu-label">Commuter</span>
            </a>
        </div>

        <div class="section-header">
            Special Offers
            <a href="{{ route('promotion') }}" class="see-all">See All</a>
        </div>
        <div class="slider">
            <img src="{{ asset('images/50.png') }}" class="slide-img" alt="Promo">
            <img src="{{ asset('images/80.png') }}" class="slide-img" alt="Promo">
        </div>

        <div class="section-header">
            Popular Trip
        </div>
        <div class="slider">
            <img src="{{ asset('images/diy.png') }}" class="dest-img" alt="Yogyakarta">
            <img src="{{ asset('images/bandung.jpg') }}" class="dest-img" alt="Bandung">
            <img src="{{ asset('images/surabaya.jpg') }}" class="dest-img" alt="Surabaya">
        </div>

    </main>

    <nav class="bottom-nav">
        <a href="{{ route('home') }}" class="nav-btn active">
            <i class="fas fa-house icon"></i>
            <span>Home</span>
        </a>
        <a href="#" class="nav-btn">
            <i class="fas fa-train icon"></i>
            <span>Train</span>
        </a>
        <a href="{{ route('public-chat') }}" class="nav-btn">
            <i class="fas fa-comments icon"></i>
            <span>Chat</span>
        </a>
        <a href="{{ route('myticket') }}" class="nav-btn">
            <i class="fas fa-receipt icon"></i>
            <span>My Tickets</span>
        </a>
        <a href="{{ route('profile') }}" class="nav-btn">
            <i class="fas fa-user icon"></i>
            <span>Profile</span>
        </a>
    </nav>
</div>

@livewireScripts
</body>
</html>