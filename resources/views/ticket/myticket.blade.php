<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo - My Tickets</title>
    
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #153e7e;
            --primary-light: #eff6ff;
            --orange: #ea580c;
            --bg-body: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --danger: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }
        body { 
            background-color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        .app-canvas {
            background-color: white;
            width: 100%;
            max-width: 450px;
            min-height: 100vh;
            box-shadow: 0 0 40px rgba(0,0,0,0.1);
            position: relative;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* HEADER AREA */
        .header-bg {
            background: var(--primary);
            padding: 30px 20px 60px;
            border-radius: 0 0 30px 30px;
            color: white;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-back {
            width: 40px; height: 40px; 
            background: rgba(255, 255, 255, 0.2); 
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; text-decoration: none; 
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .btn-back:hover { background: rgba(255, 255, 255, 0.3); transform: translateX(-3px); }

        .page-header h1 { font-size: 20px; font-weight: 700; letter-spacing: -0.5px; }

        /* CONTENT AREA */
        .content-area {
            flex: 1;
            padding: 0 20px;
            margin-top: -30px;
            padding-bottom: 100px; /* Space for bottom nav */
        }

        /* TICKET CARD */
        .ticket-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            position: relative;
            transition: transform 0.3s ease;
        }

        .ticket-card:hover { transform: translateY(-5px); }

        .ticket-card::before, .ticket-card::after {
            content: ''; position: absolute; width: 20px; height: 20px;
            background: #f1f5f9; border-radius: 50%; top: 65%;
            z-index: 2;
        }
        .ticket-card::before { left: -11px; box-shadow: inset -3px 0 5px rgba(0,0,0,0.05); }
        .ticket-card::after { right: -11px; box-shadow: inset 3px 0 5px rgba(0,0,0,0.05); }

        .card-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }

        .train-badge {
            background: var(--primary-light);
            color: var(--primary); padding: 6px 12px; border-radius: 8px;
            font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 6px;
        }

        .btn-delete {
            background: #fff1f2; color: var(--danger); border: none;
            width: 32px; height: 32px; border-radius: 10px; cursor: pointer;
            transition: all 0.2s;
        }
        .btn-delete:hover { background: var(--danger); color: white; transform: rotate(10deg); }

        .route-visual { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .stn-info { flex: 1; }
        .stn-info h3 { font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 2px; }
        .stn-info p { font-size: 11px; color: var(--text-muted); font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        .route-path {
            flex: 1.5; display: flex; flex-direction: column; align-items: center; position: relative;
        }
        .route-path i { color: var(--primary); font-size: 16px; background: white; z-index: 1; padding: 0 10px; }
        .route-path .line { 
            position: absolute; top: 10px; width: 100%; height: 2px; 
            border-top: 2px dashed #cbd5e1; z-index: 0;
        }

        .card-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding-top: 20px; border-top: 2px dashed #f1f5f9;
        }

        .booking-code {
            font-size: 12px; font-weight: 700; color: white;
            background: var(--primary); padding: 5px 12px; border-radius: 20px;
        }

        .travel-date { font-size: 12px; font-weight: 600; color: var(--text-muted); display: flex; align-items: center; gap: 6px; }

        /* EMPTY STATE */
        .empty-state {
            text-align: center; padding: 60px 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1;
        }
        .empty-illustration {
            width: 120px; height: 120px; background: var(--primary-light);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin-bottom: 24px; color: var(--primary); font-size: 50px;
        }
        .empty-state h2 { font-size: 20px; color: var(--text-dark); margin-bottom: 12px; }
        .empty-state p { font-size: 14px; color: var(--text-muted); margin-bottom: 32px; line-height: 1.6; }

        .btn-primary {
            background: var(--orange); color: white; text-decoration: none;
            padding: 16px 32px; border-radius: 15px; font-weight: 700; font-size: 15px;
            box-shadow: 0 10px 20px rgba(234, 88, 12, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(234, 88, 12, 0.3); }

        [x-cloak] { display: none !important; }

        /* NAVIGATION BAR */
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
    </style>
</head>
<body x-data="myTicketApp()">

    <div class="app-canvas">
        
       <div class="header-bg">
            <header class="page-header">
                <a href="{{ route('home') }}" class="btn-back">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <h1>My Tickets</h1>
                <div style="width: 40px;"></div>
            </header>
        </div>

        <div class="content-area">
            <template x-if="tickets.length > 0">
                <div style="margin-top: 10px;">
                    <template x-for="ticket in tickets" :key="ticket.id">
                        <div class="ticket-card">
                            <div class="card-top">
                                <div class="train-badge">
                                    <i class="fas fa-train"></i>
                                    <span x-text="ticket.train_name"></span>
                                    <span style="opacity: 0.7; font-weight: 500; font-size: 10px; margin-left: 4px;" x-text="'• ' + ticket.train_type"></span>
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
                                <div class="booking-code" x-text="'#' + (ticket.bookingCode || 'SPG881')"></div>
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
                    <h2>No tickets found!</h2>
                    <p>Tickets you book will appear here. Let's plan your next journey now!</p>
                    <a href="{{ route('home') }}" class="btn-primary">Book Now</a>
                </div>
            </template>
        </div>

        <nav class="bottom-nav">
            <a href="{{ route('home') }}" class="nav-btn">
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
            <a href="{{ route('myticket') }}" class="nav-btn active">
                <i class="fas fa-receipt icon"></i>
                <span>My Tickets</span>
            </a>
            <a href="{{ route('profile') }}" class="nav-btn">
                <i class="fas fa-user icon"></i>
                <span>Profile</span>
            </a>
        </nav>
    </div>

    <script>
        function myTicketApp() {
            return {
                tickets: @json($tickets),
                init() {
                    // Loaded from DB
                },
                removeTicket(id) {
                    if (confirm('Delete this ticket from your collection?')) {
                        // In a real app, this should call an API to delete.
                        // For now we just remove from view.
                        this.tickets = this.tickets.filter(t => t.id !== id);
                    }
                },
                getAbbr(name) {
                    if(!name) return 'STN';
                    return name.trim().substring(0, 3).toUpperCase();
                },
                formatDate(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('en-US', { 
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