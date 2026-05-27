<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | SpoorGo</title>
    <meta name="theme-color" content="#ff6b35">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;
            --primary-dark: #0e3366;
            --gray-100: #f5f5f5;
            --gray-200: #eeeeee;
            --text: #333333;
            --text-light: #64748b;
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

        /* Header */
        .header {
            background: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #f3f4f6;
            position: sticky;
            top: 0;
            z-index: 100;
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
            color: var(--text);
        }

        /* Main Content */
        .main {
            padding: 20px;
        }

        .subtitle {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 24px;
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
        }
        .empty-icon {
            width: 200px;
            height: 200px;
            margin-bottom: 24px;
        }
        .empty-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }
        .empty-desc {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 24px;
        }
        .btn-browse {
            background: var(--primary);
            color: white;
            padding: 14px 40px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-browse:hover {
            background: var(--primary-dark);
        }

        /* Cart Items */
        .cart-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            position: relative;
        }
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }
        .train-type {
            font-size: 12px;
            font-weight: 600;
            color: #6366f1;
            background: #eef2ff;
            padding: 4px 12px;
            border-radius: 12px;
            display: inline-block;
        }
        .remove-btn {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .remove-btn:hover {
            background: #fecaca;
        }
        .route-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .station {
            flex: 1;
        }
        .station-name {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }
        .station-time {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 2px;
        }
        .route-arrow {
            color: var(--text-light);
            font-size: 18px;
        }
        .trip-details {
            display: flex;
            gap: 24px;
            padding-top: 12px;
            border-top: 1px dashed #e5e7eb;
            font-size: 13px;
            color: var(--text-light);
        }
        .detail-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .price {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary);
            margin-top: 12px;
        }

        /* Summary Section */
        .summary-section {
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
            z-index: 1000;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .summary-label {
            font-size: 14px;
            color: var(--text-light);
        }
        .summary-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }
        .total-row {
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            margin-top: 8px;
        }
        .total-label {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }
        .total-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
        }
        .btn-checkout {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            margin-top: 16px;
            transition: all 0.2s;
        }
        .btn-checkout:hover {
            background: var(--primary-dark);
        }
        .btn-checkout:active {
            transform: scale(0.98);
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="cartApp()" x-cloak>

<div class="app-container">
    
    <!-- Header -->
    <header class="header">
        <a href="{{ route('home') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="page-title">Cart</h1>
    </header>

    <!-- Main Content -->
    <main class="main">
        <p class="subtitle">Select the order you want to pay for</p>

        <!-- Empty State -->
        <div x-show="cartItems.length === 0" class="empty-state">
            <svg class="empty-icon" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Empty basket illustration -->
                <rect x="40" y="60" width="120" height="100" rx="8" fill="#f3f4f6" stroke="#d1d5db" stroke-width="2"/>
                <path d="M70 60 L70 40 C70 35 75 30 80 30 L120 30 C125 30 130 35 130 40 L130 60" stroke="#9ca3af" stroke-width="2" fill="none"/>
                <circle cx="100" cy="110" r="30" fill="#e5e7eb"/>
                <path d="M85 110 L95 120 L115 100" stroke="#9ca3af" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="empty-title">Empty basket</div>
            <div class="empty-desc">Please add a trip first</div>
            <a href="{{ route('home') }}" class="btn-browse">Browse Trains</a>
        </div>

        <!-- Cart Items -->
        <div x-show="cartItems.length > 0">
            <template x-for="(item, index) in cartItems" :key="index">
                <div class="cart-item">
                    <div class="item-header">
                        <span class="train-type" x-text="item.type"></span>
                        <button @click="removeItem(index)" class="remove-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="route-info">
                        <div class="station">
                            <div class="station-name" x-text="item.from"></div>
                            <div class="station-time" x-text="item.departureTime"></div>
                        </div>
                        <i class="fas fa-arrow-right route-arrow"></i>
                        <div class="station">
                            <div class="station-name" x-text="item.to"></div>
                            <div class="station-time" x-text="item.arrivalTime"></div>
                        </div>
                    </div>
                    <div class="trip-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span x-text="item.date"></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-user"></i>
                            <span x-text="item.passengers + ' passenger(s)'"></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-chair"></i>
                            <span x-text="item.class"></span>
                        </div>
                    </div>
                    <div class="price" x-text="'Rp ' + formatPrice(item.price)"></div>
                </div>
            </template>
        </div>
    </main>

    <!-- Summary Section (only show when cart has items) -->
    <div x-show="cartItems.length > 0" class="summary-section">
        <div class="summary-row">
            <span class="summary-label">Subtotal</span>
            <span class="summary-value" x-text="'Rp ' + formatPrice(subtotal)"></span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Service Fee</span>
            <span class="summary-value" x-text="'Rp ' + formatPrice(serviceFee)"></span>
        </div>
        <div class="summary-row total-row">
            <span class="total-label">Total</span>
            <span class="total-value" x-text="'Rp ' + formatPrice(total)"></span>
        </div>
        <button @click="checkout" class="btn-checkout">
            Proceed to Checkout
        </button>
    </div>

</div>

<script>
    function cartApp() {
        return {
            cartItems: [],
            serviceFee: 5000,
            
            init() {
                // Load cart from localStorage or use demo data
                const savedCart = localStorage.getItem('spoorgo_cart');
                if (savedCart) {
                    this.cartItems = JSON.parse(savedCart);
                } else {
                    // Demo data for testing
                    this.cartItems = [
                        {
                            type: 'Intercity',
                            from: 'Jakarta',
                            to: 'Bandung',
                            date: '15 Jan 2026',
                            departureTime: '08:00',
                            arrivalTime: '11:30',
                            passengers: 2,
                            class: 'Executive',
                            price: 250000
                        },
                        {
                            type: 'Local',
                            from: 'Yogyakarta',
                            to: 'Solo',
                            date: '16 Jan 2026',
                            departureTime: '14:00',
                            arrivalTime: '15:30',
                            passengers: 1,
                            class: 'Economy',
                            price: 50000
                        }
                    ];
                }
            },
            
            get subtotal() {
                return this.cartItems.reduce((sum, item) => sum + item.price, 0);
            },
            
            get total() {
                return this.subtotal + this.serviceFee;
            },
            
            formatPrice(price) {
                return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            },
            
            removeItem(index) {
                if (confirm('Remove this item from cart?')) {
                    this.cartItems.splice(index, 1);
                    this.saveCart();
                }
            },
            
            saveCart() {
                localStorage.setItem('spoorgo_cart', JSON.stringify(this.cartItems));
            },
            
            checkout() {
                if (this.cartItems.length === 0) {
                    alert('Your cart is empty!');
                    return;
                }
                // Save cart to sessionStorage for purchase flow
                sessionStorage.setItem('spoorgo_cart', JSON.stringify(this.cartItems));
                // Redirect to purchase review page
                window.location.href = '{{ route("purchase.review") }}';
            }
        }
    }
</script>

</body>
</html>
