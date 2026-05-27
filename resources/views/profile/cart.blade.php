<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo - Invoice Saya</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;
            --primary-dark: #0d2d5a;
            --orange: #ef845d;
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

        .container { width: 100%; max-width: 420px; }

        .header-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding: 0 10px;
        }
        .header-nav h1 { color: var(--primary); font-size: 22px; font-weight: 800; }

        /* --- INVOICE PAPER (Exact Duplicate Style) --- */
        .invoice-paper {
            background-color: white;
            width: 100%;
            border-radius: 40px;
            box-shadow: 0 30px 60px -12px rgba(21, 70, 137, 0.12);
            overflow: hidden;
            position: relative;
            margin-bottom: 40px;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .header-brand { padding: 40px 30px 10px; text-align: center; position: relative; }
        
        /* Tombol Hapus di pojok invoice */
        .btn-remove {
            position: absolute; top: 20px; right: 20px;
            background: #fee2e2; color: #ef4444; border: none;
            width: 30px; height: 30px; border-radius: 10px; cursor: pointer;
        }

        .success-badge {
            background: var(--success); color: white; width: 40px; height: 40px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
        }

        .header-brand h2 { color: var(--primary); font-size: 24px; font-weight: 800; letter-spacing: -1px; }

        .ticket-card {
            background: #ffffff; border-radius: 30px; padding: 50px 25px 30px;
            position: relative; border: 1px solid #f1f5f9; margin: 35px 20px 20px;
        }

        .qr-section {
            position: absolute; top: -40px; left: 50%; transform: translateX(-50%);
            background: white; padding: 8px; border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08); border: 1px solid #f1f5f9;
        }
        .qr-section img { width: 75px; height: 75px; border-radius: 10px; }

        .train-label {
            text-align: center; font-size: 10px; font-weight: 800; color: var(--primary);
            margin-bottom: 25px; padding: 6px 16px; background: #eff6ff;
            display: inline-block; left: 50%; position: relative; transform: translateX(-50%);
            border-radius: 100px; text-transform: uppercase;
        }

        .route-visual { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .stn-info h3 { font-size: 26px; font-weight: 800; color: var(--text-dark); }
        .stn-info p { font-size: 10px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; }
        
        .route-path { flex: 1; display: flex; flex-direction: column; align-items: center; padding: 0 10px; }
        .route-path i { font-size: 16px; color: var(--orange); margin-bottom: 5px; }
        .route-path .line { width: 100%; height: 2px; background: #e2e8f0; border-radius: 2px; }

        .divider { margin: 25px -20px; border-top: 2px dashed #e2e8f0; position: relative; }
        .divider::before, .divider::after {
            content: ''; position: absolute; top: -11px; width: 22px; height: 22px;
            background: var(--bg-canvas); border-radius: 50%;
        }
        .divider::before { left: -12px; } .divider::after { right: -12px; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .info-box label { display: block; font-size: 9px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; }
        .info-box p { font-size: 13px; font-weight: 800; color: var(--text-dark); }

        .invoice-footer { padding: 25px; text-align: center; background: #fafafa; border-top: 1px solid #f1f5f9; }
        .booking-tag {
            background: var(--primary); color: white; padding: 10px 20px;
            border-radius: 12px; display: inline-block; font-weight: 800; font-size: 12px;
        }

        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="ticketsApp()">

    <div class="container">
        <div class="header-nav">
            <h1>Daftar Tiket</h1>
            <a href="index.html" style="color: var(--primary);"><i class="fas fa-home fa-lg"></i></a>
        </div>

        <template x-if="orders.length > 0">
            <div>
                <template x-for="(item, index) in orders" :key="item.id">
                    <div class="invoice-paper">
                        <div class="header-brand">
                            <button class="btn-remove" @click="removeTicket(item.id)"><i class="fas fa-trash"></i></button>
                            <div class="success-badge"><i class="fas fa-check"></i></div>
                            <h2>SPOORGO!</h2>
                            <p style="font-size: 12px; color: var(--text-muted); font-weight: 600;">E-Ticket #<span x-text="index + 1"></span></p>
                        </div>

                        <div class="ticket-card">
                            <div class="qr-section">
                                <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=SPOORGO-' + item.bookingCode" alt="QR">
                            </div>

                            <div class="train-label">
                                <i class="fas fa-train"></i> <span x-text="item.train_name"></span>
                            </div>

                            <div class="route-visual">
                                <div class="stn-info">
                                    <h3 x-text="getAbbr(item.dep)"></h3>
                                    <p x-text="item.dep"></p>
                                    <div style="font-size: 13px; font-weight: 800; color: var(--primary);" x-text="item.dep_time"></div>
                                </div>
                                <div class="route-path">
                                    <i class="fas fa-train-subway"></i>
                                    <div class="line"></div>
                                </div>
                                <div class="stn-info" style="text-align: right;">
                                    <h3 style="color: var(--orange);" x-text="getAbbr(item.dest)"></h3>
                                    <p x-text="item.dest"></p>
                                    <div style="font-size: 13px; font-weight: 800; color: var(--primary);" x-text="item.arr_time"></div>
                                </div>
                            </div>

                            <div class="divider"></div>

                            <div class="info-grid">
                                <div class="info-box">
                                    <label>Tanggal</label>
                                    <p x-text="formatDate(item.date)"></p>
                                </div>
                                <div class="info-box" style="text-align: right;">
                                    <label>Kelas</label>
                                    <p x-text="item.class"></p>
                                </div>
                                <div class="info-box">
                                    <label>Kursi</label>
                                    <p style="color: var(--orange);" x-text="item.seats"></p>
                                </div>
                                <div class="info-box" style="text-align: right;">
                                    <label>Penumpang</label>
                                    <p x-text="item.pax + ' Orang'"></p>
                                </div>
                            </div>
                        </div>

                        <div class="invoice-footer">
                            <div class="booking-tag">KODE: <span x-text="item.bookingCode"></span></div>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <template x-if="orders.length === 0">
            <div class="empty-state" x-cloak>
                <i class="fas fa-receipt fa-4x" style="opacity: 0.2; margin-bottom: 15px;"></i>
                <p>Belum ada invoice yang tersimpan.</p>
                <br>
                <a href="index.html" style="color: var(--primary); font-weight: 800; text-decoration: none;">Beli Tiket Baru</a>
            </div>
        </template>
    </div>

    <script>
        function ticketsApp() {
            return {
                orders: [],
                init() {
                    const data = localStorage.getItem('spoorgo_cart');
                    this.orders = data ? JSON.parse(data) : [];
                },
                removeTicket(id) {
                    if(confirm('Hapus invoice ini?')) {
                        this.orders = this.orders.filter(t => t.id !== id);
                        localStorage.setItem('spoorgo_cart', JSON.stringify(this.orders));
                    }
                },
                getAbbr(name) {
                    return name ? name.substring(0, 3).toUpperCase() : 'STN';
                },
                formatDate(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                }
            }
        }
    </script>
</body>
</html>