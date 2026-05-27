<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Benefit - SpoorGo</title>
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
            --gray-500: #6b7280;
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
            justify-content: flex-end;
            background: white;
            z-index: 20;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

       
        .main {
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        /* Member Header */
        .member-header {
            text-align: center;
            margin: 32px 0 24px;
        }
        .star-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .star-icon i {
            font-size: 40px;
            color: #6b7280;
        }
        .member-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        /* Toggle Basic / Premium - DIPERBAIKI agar berfungsi */
        .toggle-membership {
            display: flex;
            background: #f1f5f9;
            border-radius: 30px;
            padding: 4px;
            width: fit-content;
            margin: 0 auto 32px;
        }

        .toggle-btn {
            padding: 8px 32px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
        }

        .toggle-btn.active {
            background: white;
            color: #1f2937;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Benefit List */
        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }
        .benefit-icon {
            width: 40px;
            height: 40px;
            background: #fff7ed;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .benefit-icon i {
            font-size: 20px;
            color: var(--primary);
        }
        .benefit-text {
            flex: 1;
        }
        .benefit-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .benefit-desc {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.4;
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
<div class="app-container" x-data="{ membership: 'basic' }">

    <!-- Spacer untuk top bar -->
    <div class="header-spacer"></div>

    <!-- Top bar fixed -->
    <div class="top-bar">
            <i class="fas fa-times"></i>
        </a>
    </div>

    <!-- Main Content -->
    <main class="main">

        <div class="member-header">
            <div class="star-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="member-title">Basic Member</div>

            <!-- Toggle Basic / Premium - DIPERBAIKI -->
            <div class="toggle-membership">
                <button 
                    type="button" 
                    class="toggle-btn" 
                    :class="{ 'active': membership === 'basic' }"
                    @click="membership = 'basic'"
                >
                    Basic
                </button>
                <button 
                    type="button" 
                    class="toggle-btn" 
                    :class="{ 'active': membership === 'premium' }"
                    @click="membership = 'premium'"
                >
                    Premium
                </button>
            </div>
        </div>

        <!-- Benefit Basic -->
        <div x-show="membership === 'basic'">
            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">SpoorGo! Poin</div>
                    <div class="benefit-desc">Earn SpoorGo! Poin for every train ticket purchase</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Train Ticket Cancellation</div>
                    <div class="benefit-desc">Cancelling Tickets anywhere is much easier with Access</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Reschedule Train Ticket</div>
                    <div class="benefit-desc">With Access you can change your train schedules anywhere without having to come to the station</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">E-Boarding Pass</div>
                    <div class="benefit-desc">Print boarding passes without having to queue at the station</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Enhanced Security</div>
                    <div class="benefit-desc">Make sure your account is secure with an additional password</div>
                </div>
            </div>
        </div>

        <!-- Benefit Premium -->
        <div x-show="membership === 'premium'">
            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Double SpoorGo! Poin</div>
                    <div class="benefit-desc">Dapatkan 2x SpoorGo! Poin untuk setiap pembelian tiket</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Free Cancellation</div>
                    <div class="benefit-desc">Pembatalan tiket gratis tanpa biaya</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Unlimited Reschedule</div>
                    <div class="benefit-desc">Ubah jadwal tiket sebanyak yang kamu mau</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Priority E-Boarding</div>
                    <div class="benefit-desc">Prioritas boarding dan akses lounge</div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-title">Premium Security</div>
                    <div class="benefit-desc">Keamanan tingkat tinggi dengan verifikasi dua langkah</div>
                </div>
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
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js');
    }
</script>
</body>
</html>