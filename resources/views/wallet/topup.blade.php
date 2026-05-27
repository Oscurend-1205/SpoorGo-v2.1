<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Balance | SpoorGo</title>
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
            --gray-100: #f5f5f5;          /* ← matched with home */
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --blue-header: #1e3a8a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-100);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* === Matched with Home page container === */
        .app-container {
            max-width: 480px;                    /* ← same as home */
            margin: 0 auto;
            background: var(--gray-100);
            min-height: 100vh;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.08); /* ← same as home */
            padding-bottom: 100px;               /* ← space for bottom nav, same as home */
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
                border-radius: 0;
                overflow: hidden;
                margin: 0 auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.15); /* ← matched with home desktop */
                position: relative;
                z-index: 10;
                background: #f5f5f5;
            }
        }

        /* HEADER */
        .header {
            height: 180px;
            background: linear-gradient(135deg, var(--blue-header), #2563eb);
            padding: 24px;
            position: relative;
            color: white;
            border-bottom-right-radius: 24px;
            border-bottom-left-radius: 24px;
            display: flex;
            align-items: flex-start;
            padding-top: 40px;
        }
        
        .top-bar {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .back-btn {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 16px;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.1);
            transition: 0.2s;
        }
        .back-btn:hover { background: rgba(255,255,255,0.3); }

        .title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        /* MAIN CONTENT */
        .main {
            padding: 0 20px;
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 12px 4px;
            background: #fff;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            transition: all 0.2s ease;
            cursor: pointer;
            height: 100%;
        }
        .item:hover {
            border-color: var(--primary);
            background: #fff7ed;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255,107,53,0.1);
        }
        .item img {
            width: 40px; height: 40px; object-fit: contain; margin-bottom: 8px;
        }
        .item span {
            font-size: 11px;
            color: var(--text-gray);
            font-weight: 500;
            line-height: 1.2;
        }

        /* DEBIT CARD LINK */
        .debit-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.02);
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
        }
        .debit-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }
        .debit-info {
            display: flex; align-items: center; gap: 16px;
        }
        .debit-icon-bg {
            width: 48px; height: 48px;
            background: #fff7ed;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            font-size: 20px;
        }
        .debit-logos {
            display: flex; gap: 8px; margin-top: 6px;
        }
        .debit-logos img { height: 20px; opacity: 0.8; }

        /* BOTTOM NAV - matched with home */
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

    <!-- Header -->
    <header class="header">
        <div class="top-bar">
            <a href="javascript:history.back()" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="title">Top Up Balance</h2>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="wrapper">
            <!-- Bank Transfer -->
            <div class="card">
                <h3 class="section-title"><i class="fas fa-building-columns" style="color:#64748b"></i> Bank Transfer</h3>
                <div class="grid">
                    <div class="item"><img src="{{ asset('images/bca.png') }}" alt="BCA"><span>BCA</span></div>
                    <div class="item"><img src="{{ asset('images/bri.png') }}" alt="BRI"><span>BRI</span></div>
                    <div class="item"><img src="{{ asset('images/mandiri.png') }}" alt="Mandiri"><span>Mandiri</span></div>
                    <div class="item"><img src="{{ asset('images/bni.png') }}" alt="BNI"><span>BNI</span></div>
                    <div class="item"><img src="{{ asset('images/bsi.png') }}" alt="BSI"><span>BSI</span></div>
                    <div class="item"><img src="{{ asset('images/dm.png') }}" alt="BTN"><span>BTN</span></div>
                    <div class="item"><img src="{{ asset('images/permata.png') }}" alt="Permata"><span>Permata</span></div>
                    <div class="item"><img src="{{ asset('images/btn.png') }}" alt="Danamon"><span>Danamon</span></div>
                </div>
            </div>

            <!-- Merchant & E-Wallet -->
            <div class="card">
                <h3 class="section-title"><i class="fas fa-store" style="color:#64748b"></i> Merchant & E-Wallet</h3>
                <div class="grid">
                    <div class="item"><img src="{{ asset('images/indo.png') }}" alt="Indomaret"><span>Indomaret</span></div>
                    <div class="item"><img src="{{ asset('images/alfa.png') }}" alt="Alfamart"><span>Alfamart</span></div>
                    <div class="item"><img src="{{ asset('images/midi.png') }}" alt="Alfamidi"><span>Alfamidi</span></div>
                    <div class="item"><img src="{{ asset('images/bl.png') }}" alt="BRILink"><span>BRILink</span></div>
                    <div class="item"><img src="{{ asset('images/link.png') }}" alt="LinkAja"><span>LinkAja</span></div>
                    <div class="item"><img src="{{ asset('images/ovo.png') }}" alt="OVO"><span>OVO</span></div>
                    <div class="item"><img src="{{ asset('images/dana.png') }}" alt="DANA"><span>DANA</span></div>
                    <div class="item"><img src="{{ asset('images/shopee.png') }}" alt="SeaBank"><span>SeaBank</span></div>
                </div>
            </div>

            <!-- Debit Card -->
            <a href="{{ route('wallet.topup.debit') }}" class="debit-card">
                <div class="debit-info">
                    <div class="debit-icon-bg">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div>
                        <div class="section-title" style="margin:0;font-size:15px;">Use Debit Card</div>
                        <div class="debit-logos">
                            <img src="{{ asset('images/visa.png') }}" alt="Visa">
                            <img src="{{ asset('images/mc.png') }}" alt="Mastercard">
                            <img src="{{ asset('images/gpn.png') }}" alt="GPN">
                        </div>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color:#cbd5e1"></i>
            </a>
        </div>
    </main>

    <!-- Bottom Navigation - same structure as home -->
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
        <a href="#" class="nav-btn">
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
</script>
</body>
</html>