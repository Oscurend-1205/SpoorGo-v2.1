<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo - E-Ticket Invoice</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;
            --primary-dark: #0d2d5a;
            --orange: #ef845d;
            --orange-dark: #d96d45;
            --success: #10b981;
            --bg-canvas: #f1f5f9;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background-color: var(--bg-canvas);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background-image: radial-gradient(circle at 10% 20%, rgba(21, 70, 137, 0.08) 0%, transparent 25%);
        }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        /* --- INVOICE PAPER --- */
        .invoice-paper {
            background-color: white;
            width: 100%;
            max-width: 420px;
            border-radius: 40px;
            box-shadow: 0 40px 100px -20px rgba(21, 70, 137, 0.15);
            overflow: hidden;
            position: relative;
            margin-bottom: 25px;
            animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp { 
            from { opacity: 0; transform: translateY(40px) scale(0.95); } 
            to { opacity: 1; transform: translateY(0) scale(1); } 
        }

        .header-brand { padding: 45px 30px 20px; text-align: center; }
        .success-badge {
            background: var(--success); color: white; width: 44px; height: 44px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
            font-size: 20px;
        }

        .header-brand h1 { color: var(--primary); font-size: 26px; font-weight: 800; letter-spacing: -1px; }

        .ticket-card {
            background: #ffffff; border-radius: 30px; padding: 55px 25px 30px;
            position: relative; border: 1px solid #f1f5f9; margin: 35px 25px 0;
            transition: transform 0.3s ease;
        }
        .ticket-card:hover { transform: translateY(-5px); }

        .qr-section {
            position: absolute; top: -45px; left: 50%; transform: translateX(-50%);
            background: white; padding: 10px; border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08); border: 1px solid #f1f5f9;
        }
        .qr-section img { width: 85px; height: 85px; display: block; border-radius: 12px; }

        .train-label {
            text-align: center; font-size: 11px; font-weight: 800; color: var(--primary);
            margin-bottom: 25px; padding: 8px 20px; background: #eff6ff;
            display: inline-block; left: 50%; position: relative; transform: translateX(-50%);
            border-radius: 100px; text-transform: uppercase; letter-spacing: 0.5px;
        }

        .route-visual { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .stn-info h3 { font-size: 30px; font-weight: 800; color: var(--text-dark); letter-spacing: -1px; }
        .stn-info p { font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; }
        .stn-info .time { font-size: 16px; font-weight: 800; color: var(--primary); margin-top: 5px; }

        .route-path { flex: 1; display: flex; flex-direction: column; align-items: center; padding: 0 15px; }
        .route-path i { font-size: 18px; color: var(--orange); margin-bottom: 8px; transition: transform 0.5s ease; }
        .ticket-card:hover .route-path i { transform: translateX(5px); }
        .route-path .line { width: 100%; height: 2px; background: #e2e8f0; position: relative; border-radius: 2px; }

        .divider { margin: 30px -25px; border-top: 2px dashed #e2e8f0; position: relative; }
        .divider::before, .divider::after {
            content: ''; position: absolute; top: -13px; width: 26px; height: 26px;
            background: var(--bg-canvas); border-radius: 50%;
        }
        .divider::before { left: -14px; } .divider::after { right: -14px; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 15px; }
        .info-box label { display: block; font-size: 10px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 5px; letter-spacing: 0.5px; }
        .info-box p { font-size: 14px; font-weight: 800; color: var(--text-dark); }

        .invoice-footer { padding: 35px 30px; text-align: center; background: #fafafa; border-top: 1px solid #f1f5f9; }
        .booking-tag {
            background: var(--primary); color: white; padding: 12px 24px;
            border-radius: 15px; display: inline-block; font-weight: 800; font-size: 14px;
            box-shadow: 0 8px 15px rgba(21, 70, 137, 0.2);
        }

        /* --- ACTION BUTTONS --- */
        .action-area { 
            display: flex; flex-direction: column; gap: 14px; width: 100%; max-width: 420px; 
        }

        .btn {
            text-decoration: none; border: none; padding: 18px 24px; border-radius: 22px;
            font-weight: 800; font-size: 15px; cursor: pointer; display: flex;
            align-items: center; justify-content: center; gap: 12px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: white; position: relative; overflow: hidden;
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1);
        }

        .btn:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -5px rgba(0,0,0,0.15); }
        .btn:active { transform: translateY(0) scale(0.98); }

        .btn-cart { background: linear-gradient(135deg, #f59e0b 0%, var(--orange) 100%); }
        .btn-view { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
        .btn-print { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); }
        .btn-home { 
            background: rgba(255, 255, 255, 0.9); color: var(--primary); 
            border: 2px solid #e2e8f0; 
        }

        .btn:disabled { 
            background: var(--success) !important; cursor: default; transform: none !important; 
        }

        [x-cloak] { display: none !important; }

        @media print {
            .action-area { display: none; }
            body { background: white; padding: 0; }
            .invoice-paper { box-shadow: none; border: 1px solid #eee; margin: 0; }
        }
    </style>
</head>
<body x-data="invoiceApp()">

    <div class="invoice-paper" x-cloak x-show="data">
        <div class="header-brand">
            <div class="success-badge"><i class="fas fa-check"></i></div>
            <h1>SPOORGO!</h1>
            <p style="font-size: 14px; color: var(--text-muted); font-weight: 600;">E-Ticket & Boarding Pass</p>
        </div>

        <div class="ticket-card">
            <div class="qr-section">
                <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=SPOORGO-' + bookingCode" alt="QR">
            </div>

            <div class="train-label">
                <i class="fas fa-train" style="margin-right: 6px;"></i> <span x-text="data.train_name"></span>
            </div>

            <div class="route-visual">
                <div class="stn-info">
                    <h3 x-text="getAbbr(data.dep)"></h3>
                    <p x-text="data.dep"></p>
                    <div class="time" x-text="data.dep_time"></div>
                </div>
                <div class="route-path">
                    <i class="fas fa-train-subway"></i>
                    <div class="line"></div>
                </div>
                <div class="stn-info" style="text-align: right;">
                    <h3 style="color: var(--orange);" x-text="getAbbr(data.dest)"></h3>
                    <p x-text="data.dest"></p>
                    <div class="time" x-text="data.arr_time"></div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="info-grid">
                <div class="info-box">
                    <label>Date</label>
                    <p x-text="formatDate(data.date)"></p>
                </div>
                <div class="info-box" style="text-align: right;">
                    <label>Train No.</label>
                    <p x-text="data.train_no"></p>
                </div>
                <div class="info-box">
                    <label>Class</label>
                    <p x-text="data.class"></p>
                </div>
                <div class="info-box" style="text-align: right;">
                    <label>Seat</label>
                    <p style="color: var(--orange);" x-text="data.seats"></p>
                </div>
            </div>
        </div>

        <div class="invoice-footer">
            <div class="booking-tag">BOOKING CODE: <span x-text="bookingCode"></span></div>
            <p style="font-size: 11px; color: var(--text-muted); margin-top: 20px; font-weight: 600;">
                © 2026 SpoorGo Indonesia.
            </p>
        </div>
    </div>

    <div class="action-area" x-cloak x-show="data">
        <button class="btn btn-cart" @click="addToCart()" :disabled="isSaved" x-show="!isSaved">
            <i class="fas fa-bookmark"></i>
            <span>Save to My Tickets</span>
        </button>

        <a href="/myticket" class="btn btn-view" x-show="isSaved">
            <i class="fas fa-ticket-alt"></i>
            <span>View My Collection</span>
        </a>

        <button class="btn btn-print" @click="window.print()">
            <i class="fas fa-file-pdf"></i> Print / Save PDF
        </button>

        <a href="/" class="btn btn-home">
            <i class="fas fa-house"></i> Back to Home
        </a>
    </div>

    <script>
        function invoiceApp() {
            return {
                data: null,
                bookingCode: '',
                isSaved: false,

                init() {
                    const params = new URLSearchParams(window.location.search);
                    
                    this.data = {
                        train_name: params.get('train_name') || 'Commuter Line',
                        train_no: params.get('train_no') || 'KA-414',
                        dep: params.get('dep') || 'Origin',
                        dest: params.get('dest') || 'Destination',
                        dep_time: params.get('dep_time') || '00:00',
                        arr_time: params.get('arr_time') || '00:00',
                        date: params.get('date') || new Date().toISOString().split('T')[0],
                        class: params.get('class') || 'Economy',
                        seats: params.get('seats') || 'L-1',
                        pax: params.get('pax') || '1'
                    };

                    this.bookingCode = params.get('booking_code') || Math.random().toString(36).substring(2, 10).toUpperCase();
                    
                    this.checkStorage();
                },

                addToCart() {
                    let cart = JSON.parse(localStorage.getItem('spoorgo_cart')) || [];
                    
                    const ticketObj = {
                        id: 'SGO-' + Date.now(),
                        bookingCode: this.bookingCode,
                        ...this.data
                    };

                    cart.push(ticketObj);
                    localStorage.setItem('spoorgo_cart', JSON.stringify(cart));
                    
                    this.isSaved = true;
                    alert('Ticket saved successfully to your collection!');
                },

                checkStorage() {
                    let cart = JSON.parse(localStorage.getItem('spoorgo_cart')) || [];
                    this.isSaved = cart.some(item => item.bookingCode === this.bookingCode);
                },

                getAbbr(name) {
                    return name ? name.substring(0, 3).toUpperCase() : 'STN';
                },

                formatDate(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
                }
            }
        }
    </script>
</body>
</html>