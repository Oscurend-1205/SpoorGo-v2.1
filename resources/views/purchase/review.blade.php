<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Purchase | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        :root {
            --primary: #154689;
            --text: #333333;
            --text-light: #64748b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
            color: var(--text);
            min-height: 100vh;
        }
        .app-container {
            max-width: 480px;
            margin: 0 auto;
            background: white;
            min-height: 100vh;
            padding-bottom: 120px;
            box-shadow: 0 0 30px rgba(0,0,0,0.08); /* Added basic shadow */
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
        .header {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #f3f4f6;
        }
        .back-btn {
            width: 44px;
            height: 44px;
            background: #154689;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
        }
        .back-btn:active { transform: scale(0.95); }
        .page-title {
            font-size: 20px;
            font-weight: 700;
        }
        .main {
            padding: 20px;
        }
        .subtitle {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .cart-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
        }
        .train-type {
            font-size: 12px;
            font-weight: 600;
            color: #6366f1;
            background: #eef2ff;
            padding: 4px 12px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .route {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .station-name {
            font-size: 16px;
            font-weight: 700;
        }
        .price {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary);
            margin-top: 8px;
        }
        .summary {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e5e7eb;
            padding: 16px 20px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.08);
            max-width: 480px;
            margin: 0 auto;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .btn-next {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="app-container">
    <header class="header">
        <a href="{{ route('cart') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <h1 class="page-title">Review Purchase</h1>
    </header>

    <main class="main">
        <p class="subtitle">Review your ticket selection</p>

        @foreach($cartItems as $item)
        <div class="cart-item">
            <span class="train-type">{{ $item['type'] ?? 'Train' }}</span>
            <div class="route">
                <div>
                    <div class="station-name">{{ $item['from'] ?? '' }}</div>
                    <div style="font-size:13px;color:#64748b;">{{ $item['departureTime'] ?? '' }}</div>
                </div>
                <i class="fas fa-arrow-right" style="color:#64748b;"></i>
                <div>
                    <div class="station-name">{{ $item['to'] ?? '' }}</div>
                    <div style="font-size:13px;color:#64748b;">{{ $item['arrivalTime'] ?? '' }}</div>
                </div>
            </div>
            <div style="font-size:13px;color:#64748b;">
                <i class="fas fa-calendar"></i> {{ $item['date'] ?? '' }} • 
                <i class="fas fa-user"></i> {{ $item['passengers'] ?? 1 }} passenger(s)
            </div>
            <div class="price">Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</div>
        </div>
        @endforeach
    </main>

    <div class="summary">
        <div class="summary-row">
            <span>Subtotal</span>
            <span style="font-weight:600;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Service Fee</span>
            <span style="font-weight:600;">Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row" style="padding-top:12px;border-top:1px solid #e5e7eb;margin-top:8px;">
            <span style="font-weight:700;">Total</span>
            <span style="font-size:20px;font-weight:800;color:var(--primary);">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <a href="{{ route('purchase.password.form') }}">
            <button class="btn-next">Continue</button>
        </a>
    </div>
</div>

</body>
</html>
