<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History | SpoorGo</title>
    <meta name="theme-color" content="#1e40af">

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
            --blue-header: #1e40af;
            --green: #10b981;
            --red: #ef4444;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            color: #333;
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

        /* Header biru full atas */
        .header {
            height: 220px;
            background: var(--blue-header);
            position: relative;
            padding: 24px;
            color: white;
            border-bottom-right-radius: 30px;
            border-bottom-left-radius: 30px;
        }
        .header::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.4), transparent);
            border-bottom-right-radius: 30px;
            border-bottom-left-radius: 30px;
        }

        .top-bar {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 70px;
        }

        .back-btn {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 16px;
            border: 1px solid rgba(255,255,255,0.1);
            text-decoration: none;
            transition: 0.2s;
        }
        .back-btn:hover { background: rgba(255,255,255,0.3); }

        .title {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
        }

        .main {
            padding: 0 20px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        .wrapper { max-width: 480px; margin: 0 auto; }

        /* Filter Dropdown */
        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-select {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 140px;
        }

        /* Tabs */
        .tabs {
            display: flex;
            background: white;
            border-radius: 30px;
            padding: 6px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }
        .tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            transition: all 0.2s;
        }
        .tab.active {
            background: var(--blue-header);
            color: white;
        }

        /* Transaction Item */
        .transaction {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .transaction:last-child { border-bottom: none; }
        .trans-icon {
            width: 44px; height: 44px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            color: white;
            flex-shrink: 0;
        }
        .trans-payment { background: #3b82f6; }
        .trans-topup { background: var(--green); }
        .trans-refund { background: #8b5cf6; }

        .trans-details { flex: 1; }
        .trans-title { font-weight: 600; font-size: 15px; }
        .trans-desc { font-size: 13px; color: #64748b; margin-top: 2px; }

        .trans-amount {
            font-size: 16px;
            font-weight: 700;
        }
        .trans-out { color: var(--red); }
        .trans-in { color: var(--green); }

        /* Month Header */
        .month-header {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin: 32px 0 16px;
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

    <!-- Header biru full -->
    <header class="header">
        <div class="top-bar">
            <a href="javascript:history.back()" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="title">Transaction History</h2>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="wrapper">

            <!-- Filters -->
            <div class="filters">
                <div class="filter-select">
                    All Date <i class="fas fa-chevron-down"></i>
                </div>
                <div class="filter-select">
                    Payment Method <i class="fas fa-chevron-down"></i>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <div class="tab active">All</div>
                <div class="tab">Top Up</div>
                <div class="tab">Payment</div>
                <div class="tab">Refund</div>
            </div>

            <!-- December 2025 -->
            <div class="month-header">December 2025</div>
            <div class="transaction">
                <div class="trans-icon trans-payment"><i class="fas fa-train"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Payment Successful</div>
                    <div class="trans-desc">Tay Tiket Malang - Jakarta<br>16 December 2025</div>
                </div>
                <div class="trans-amount trans-out">- Rp. 300.000</div>
            </div>
            <div class="transaction">
                <div class="trans-icon trans-payment"><i class="fas fa-train"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Payment Successful</div>
                    <div class="trans-desc">Tay Tiket Surabaya - Malang<br>10 December 2025</div>
                </div>
                <div class="trans-amount trans-out">- Rp. 120.000</div>
            </div>
            <div class="transaction">
                <div class="trans-icon trans-topup"><i class="fas fa-wallet"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Top Up</div>
                    <div class="trans-desc">Bank Transfer - Bank BCA<br>11 December 2025</div>
                </div>
                <div class="trans-amount trans-in">+ Rp. 500.000</div>
            </div>

            <!-- November 2025 -->
            <div class="month-header">November 2025</div>
            <div class="transaction">
                <div class="trans-icon trans-refund"><i class="fas fa-undo"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Refund</div>
                    <div class="trans-desc">SpoorGo! Pay<br>22 November 2025</div>
                </div>
                <div class="trans-amount trans-in">+ Rp. 150.000</div>
            </div>
            <div class="transaction">
                <div class="trans-icon trans-payment"><i class="fas fa-train"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Payment Successful</div>
                    <div class="trans-desc">Tay Tiket Surabaya - Jogjakarta<br>25 November 2025</div>
                </div>
                <div class="trans-amount trans-out">- Rp. 250.000</div>
            </div>
            <div class="transaction">
                <div class="trans-icon trans-topup"><i class="fas fa-wallet"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Top Up</div>
                    <div class="trans-desc">Bank Transfer - Bank BRI<br>20 November 2025</div>
                </div>
                <div class="trans-amount trans-in">+ Rp. 50.000</div>
            </div>
            <div class="transaction">
                <div class="trans-icon trans-payment"><i class="fas fa-train"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Payment Successful</div>
                    <div class="trans-desc">Tay Tiket Malang - Banyuwangi<br>25 November 2025</div>
                </div>
                <div class="trans-amount trans-out">- Rp. 120.000</div>
            </div>

            <!-- October 2025 -->
            <div class="month-header">October 2025</div>
            <div class="transaction">
                <div class="trans-icon trans-topup"><i class="fas fa-credit-card"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Top Up</div>
                    <div class="trans-desc">Debit Card - BCA<br>13 October 2025</div>
                </div>
                <div class="trans-amount trans-in">+ Rp. 200.000</div>
            </div>
            <div class="transaction">
                <div class="trans-icon trans-refund"><i class="fas fa-undo"></i></div>
                <div class="trans-details">
                    <div class="trans-title">Refund</div>
                    <div class="trans-desc">SpoorGo! Pay<br>17 October 2025</div>
                </div>
                <div class="trans-amount trans-in">+ Rp. 70.000</div>
            </div>

        </div>
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('home') }}" class="nav-btn active">
            <i class="fas fa-house icon"></i>
            <span>Home</span>
        </a>
        <a href="#" class="nav-btn">
            <i class="fas fa-train icon"></i>
            <span>Train</span>
        </a>
        <a href="#" class="nav-btn">
            <div style="background: #e5e7eb; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1f2937;">
                <i class="fas fa-percent" style="font-size astrophysics: 12px;"></i>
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