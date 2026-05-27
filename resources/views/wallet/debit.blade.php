<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debit Top Up | SpoorGo</title>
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
            --gray-100: #f5f5f5;
            --gray-200: #eeeeee;
            --text: #333333;
            --blue-dark: #1e3a8a;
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

        /* Header biru full atas */
        .header {
            height: 200px;
            background: linear-gradient(to bottom, var(--blue-dark), #1e40af);
            position: relative;
            padding: 24px;
            color: white;
            border-bottom-right-radius: 30px;
            border-bottom-left-radius: 30px;
        }
        .header::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), transparent);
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
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(4px);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 18px;
            border: 1px solid rgba(255,255,255,0.3);
            flex-shrink: 0;
        }

        .title {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
            margin: 0;
        }

        .main {
            padding: 0 20px;
            position: relative;
            z-index: 10;
            margin-top: -50px;
        }
        .wrapper { max-width: 480px; margin: 0 auto; }

        /* Debit Card Button - dengan animasi mirip .item di topup.blade.php */
        .debit-button {
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            width: 100%;
            cursor: pointer;
            text-align: left;
            transition: all .2s;
            display: block;
        }
        .debit-button:hover, .debit-button:active {
            border-color: var(--primary);
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(255,107,53,.2);
        }
        .debit-button .inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        /* Card Number Field */
        .input-card {
            background: white;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 32px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border-bottom: 3px solid var(--primary);
        }
        .input-card label {
            display: block;
            color: var(--primary);
            font-size: 14px;
            margin-bottom: 8px;
        }
        .input-card input {
            width: 100%;
            border: none;
            font-size: 16px;
            outline: none;
            color: #333;
        }

        /* Amount Section */
        .amount-section {
            margin-bottom: 60px;
        }
        .amount-prefix {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .amount-input {
            border: none;
            border-bottom: 2px solid #e2e8f0;
            font-size: 28px;
            font-weight: 600;
            width: 100%;
            padding: 8px 0;
            outline: none;
        }

        /* Confirm Button */
        .confirm-btn {
            background: #e5e7eb;
            color: #9ca3af;
            border: none;
            border-radius: 30px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            cursor: not-allowed;
        }
        .confirm-btn.active {
            background: var(--primary);
            color: white;
            cursor: pointer;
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

    <!-- Header biru full -->
    <header class="header">
        <div class="top-bar">
            <a href="javascript:history.back()" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="title">Lets Top Up</h2>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="wrapper">

            @if(session('error'))
                <div style="background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px;">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px;">
                    <ul style="margin: 0; padding-left: 16px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('wallet.topup.process') }}" x-data="{ amount: '', isValid: false }" @input="isValid = amount >= 10000">
                @csrf

                <!-- Debit Card Button -->
                <button type="button" class="debit-button">
                    <div class="inner">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="display: flex; gap: 8px;">
                                <img src="{{ asset('images/visa.png') }}" alt="Visa" style="height: 36px;" onerror="this.style.display='none'">
                                <img src="{{ asset('images/mc.png') }}" alt="Mastercard" style="height: 36px;" onerror="this.style.display='none'">
                            </div>
                            <div>
                                <div style="font-weight: 700; font-size: 18px; color: #1e293b;">Debit Card</div>
                            </div>
                        </div>
                        <span style="color: #22c55e; font-weight: 600; font-size: 14px;"><i class="fas fa-check-circle"></i> Selected</span>
                    </div>
                </button>

                <!-- Card Number -->
                <div class="input-card" style="margin-bottom: 16px;">
                    <label>Card Number</label>
                    <input type="tel" name="card_number" inputmode="numeric" placeholder="1234 5678 9012 3456" maxlength="19" value="{{ old('card_number') }}" required>
                </div>

                <!-- Card Holder Name -->
                <div class="input-card" style="margin-bottom: 16px;">
                    <label>Card Holder Name</label>
                    <input type="text" name="card_holder" placeholder="JOHN DOE" value="{{ old('card_holder') }}" required style="text-transform: uppercase;">
                </div>

                <!-- Expiry & CVV Row -->
                <div style="display: flex; gap: 16px; margin-bottom: 16px;" x-data="{
                    init() {
                        if(this.$refs.hidden_expiry.value) {
                            const [m, y] = this.$refs.hidden_expiry.value.split('/');
                            this.$refs.month_picker.value = '20' + y + '-' + m;
                        }
                    },
                    syncExpiry(val) {
                        if(!val) return;
                        const [y, m] = val.split('-');
                        this.$refs.hidden_expiry.value = m + '/' + y.slice(-2);
                    }
                }">
                    <div class="input-card" style="flex: 1; margin-bottom: 0;">
                        <label>Expiry Date</label>
                        <input type="month" x-ref="month_picker" @change="syncExpiry($el.value)" style="width: 100%; border: none; outline: none; background: transparent; font-size: 14px; font-family: inherit; color: #333;" required>
                        <input type="hidden" name="expiry_date" x-ref="hidden_expiry" value="{{ old('expiry_date') }}">
                    </div>
                    <div class="input-card" style="flex: 1; margin-bottom: 0;">
                        <label>CVV</label>
                        <input type="password" name="cvv" placeholder="***" maxlength="3" required>
                    </div>
                </div>

                <!-- Amount -->
                <div class="amount-section" style="margin-bottom: 32px;">
                    <div class="amount-prefix">Top Up Amount (Rp)</div>
                    <input type="number" name="amount" class="amount-input" placeholder="Minimal 10.000" min="10000" max="10000000" x-model="amount" value="{{ old('amount') }}" required>
                    <div style="font-size: 12px; color: #64748b; margin-top: 8px;">Min: Rp 10.000 | Max: Rp 10.000.000</div>
                </div>

                <!-- Confirm Button -->
                <button type="submit" class="confirm-btn" :class="{ 'active': isValid }">
                    <i class="fas fa-lock" style="margin-right: 8px;"></i> CONFIRM TOP UP
                </button>
            </form>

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