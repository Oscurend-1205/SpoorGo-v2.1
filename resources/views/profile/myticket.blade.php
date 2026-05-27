<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo - My Tickets</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;
            --primary-light: #eff6ff;
            --primary-dark: #0d2d5a;
            --orange: #ef845d;
            --bg-canvas: #ffffff;
            --bg-body: #f0f4f8; 
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --danger: #f43f5e;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background-color: var(--bg-body);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 0;
            position: relative;
            overflow-x: hidden;
        }

        .app-canvas {
            background-color: var(--bg-canvas);
            width: 100%;
            max-width: 420px;
            min-height: 100vh;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
            padding: 25px 20px;
            position: relative;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1;
        }

        .blue-blob {
            position: absolute; top: -20px; left: -20px;
            width: 100px; height: 100px; background: var(--primary-light);
            filter: blur(40px); border-radius: 50%; z-index: -1;
        }

        /* --- HEADER HOVER --- */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-top: 10px;
        }

        .btn-back {
            width: 40px; height: 40px; 
            background: white; 
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); text-decoration: none; 
            border: 1px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Hover: Back Button */
        .btn-back:hover {
            background-color: var(--primary);
            color: white;
            transform: translateX(-3px);
            box-shadow: 0 4px 12px rgba(21, 70, 137, 0.2);
        }

        .page-header h1 { 
            font-size: 18px; 
            font-weight: 800; 
            color: var(--primary); 
            letter-spacing: -0.5px;
        }

        /* --- TICKET CARD HOVER --- */
        .ticket-card {
            background: white;
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 18px;
            position: relative;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px rgba(21, 70, 137, 0.02);
            transition: all 0.3s ease;
        }
        /* Hover: Ticket Card */
        .ticket-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-light);
            box-shadow: 0 12px 25px rgba(21, 70, 137, 0.08);
        }

        .ticket-card::before, .ticket-card::after {
            content: ''; position: absolute; width: 18px; height: 18px;
            background: var(--bg-canvas); border-radius: 50%; top: 62%;
            border: 1px solid #f1f5f9; z-index: 2;
        }
        .ticket-card::before { left: -10px; }
        .ticket-card::after { right: -10px; }

        .card-top {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;
        }

        .train-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; padding: 6px 12px; border-radius: 10px;
            font-size: 10px; font-weight: 700; display: flex; align-items: center; gap: 6px;
        }

        /* Hover: Delete Button */
        .btn-delete {
            background: #fff1f2; color: var(--danger); border: none;
            width: 30px; height: 30px; border-radius: 8px; cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-delete:hover {
            background-color: var(--danger);
            color: white;
            transform: rotate(15deg) scale(1.1);
        }

        .route-visual {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
        }

        .stn-info h3 { font-size: 22px; font-weight: 800; color: var(--text-dark); transition: color 0.3s; }
        /* Animasi warna saat card di hover */
        .ticket-card:hover .stn-info h3:first-child { color: var(--primary); }

        .stn-info p { font-size: 10px; color: var(--text-muted); font-weight: 700; }

        .route-path {
            flex: 1; display: flex; flex-direction: column; align-items: center; padding: 0 10px; position: relative;
        }
        .route-path i { color: var(--primary); font-size: 14px; background: white; z-index: 1; padding: 0 8px; transition: transform 0.5s ease; }
        /* Animasi ikon kereta saat card di hover */
        .ticket-card:hover .route-path i { transform: translateX(5px); }

        .route-path .line { 
            position: absolute; top: 10px; width: 100%; height: 2px; 
            border-top: 2px dashed #cbd5e1; z-index: 0;
        }

        .card-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding-top: 18px; border-top: 2px dashed #f1f5f9;
        }

        .booking-code {
            font-size: 12px; font-weight: 800; color: var(--primary);
            background: var(--primary-light); padding: 4px 10px; border-radius: 6px;
        }

        .travel-date {
            font-size: 11px; font-weight: 700; color: var(--text-muted);
            display: flex; align-items: center; gap: 5px;
        }

        /* --- BUTTON PRIMARY HOVER --- */
        .btn-primary {
            background: var(--primary); color: white; text-decoration: none;
            padding: 15px 30px; border-radius: 16px; font-weight: 800; font-size: 14px;
            display: block; width: 100%; text-align: center;
            box-shadow: 0 10px 20px rgba(21, 70, 137, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: scale(1.02);
            box-shadow: 0 15px 30px rgba(21, 70, 137, 0.3);
        }
        .btn-primary:active { transform: scale(0.98); }

        [x-cloak] { display: none !important; }
        .app-canvas::-webkit-scrollbar { width: 0; background: transparent; }
    </style>
</head>
<body x-data="myTicketApp()">

    <div class="app-canvas">
        <div class="blue-blob"></div>
        
        <header class="page-header">
            <a href="/" class="btn-back">
                <i class="fas fa-chevron-left"></i>
            </a>
            <h1>Tiket Saya</h1>
            <div style="width: 40px;"></div>
        </header>

        <template x-if="tickets.length > 0">
            <div style="flex: 1;">
                <template x-for="ticket in tickets" :key="ticket.id">
                    <div class="ticket-card">
                        <div class="card-top">
                            <div class="train-badge">
                                <i class="fas fa-train"></i>
                                <span x-text="ticket.train_name"></span>
                            </div>
                            <button class="btn-delete" @click="removeTicket(ticket.id)">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>

                        <div class="route-visual">
                            <div class="stn-info">
                                <h3 x-text="getAbbr(ticket.dep)"></h3>
                                <p x-text="ticket.dep"></p>
                            </div>
                            <div class="route-path">
                                <div class="line"></div>
                                <i class="fas fa-train-subway"></i>
                            </div>
                            <div class="stn-info" style="text-align: right;">
                                <h3 x-text="getAbbr(ticket.dest)" style="color: var(--orange);"></h3>
                                <p x-text="ticket.dest"></p>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="booking-code" x-text="'#' + ticket.bookingCode"></div>
                            <div class="travel-date">
                                <i class="far fa-calendar-alt" style="color: var(--primary);"></i>
                                <span x-text="formatDate(ticket.date)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <template x-if="tickets.length === 0">
            <div class="empty-state" x-cloak>
                <div class="empty-illustration">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h2>Belum ada tiket</h2>
                <p>Tiket yang sudah kamu beli akan muncul di sini untuk perjalananmu.</p>
                <a href="/" class="btn-primary">Cari Tiket Sekarang</a>
            </div>
        </template>
    </div>

    <script>
        function myTicketApp() {
            return {
                tickets: [],
                init() {
                    const saved = localStorage.getItem('spoorgo_cart');
                    this.tickets = saved ? JSON.parse(saved) : [];
                },
                removeTicket(id) {
                    if (confirm('Hapus tiket ini?')) {
                        this.tickets = this.tickets.filter(t => t.id !== id);
                        localStorage.setItem('spoorgo_cart', JSON.stringify(this.tickets));
                    }
                },
                getAbbr(name) {
                    if(!name) return 'STN';
                    return name.trim().substring(0, 3).toUpperCase();
                },
                formatDate(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('id-ID', { 
                        day: 'numeric', 
                        month: 'short', 
                        year: 'numeric' 
                    });
                }
            }
        }
    </script>
</body>
</html>