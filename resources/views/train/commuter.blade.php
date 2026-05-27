<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo - Commuter Line</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;      /* SpoorGo Main Blue */
            --primary-light: #2563eb; /* Light Blue */
            --orange: #ef845d;       /* SpoorGo Orange Accent */
            --bg-canvas: #f1f5f9;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            /* SpoorGo Blue Gradient */
            --grad-blue: linear-gradient(135deg, #0f172a 0%, #154689 50%, #1e40af 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background-color: var(--bg-canvas);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        /* Mobile-First Container (Shell) */
        .app-shell {
            background-color: white;
            width: 100%;
            max-width: 420px;
            min-height: 100vh;
            box-shadow: 0 0 50px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* SpoorGo Blue Header */
        .header-bg {
            background: var(--grad-blue);
            padding: 50px 25px 100px;
            border-radius: 0 0 40px 40px;
            color: white;
        }

        .nav-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-bar h1 { font-size: 20px; font-weight: 700; letter-spacing: -0.5px; }
        .nav-bar i { font-size: 18px; cursor: pointer; opacity: 0.9; transition: 0.3s; }
        .nav-bar i:hover { color: var(--orange); }

        /* Main Floating Card */
        .main-card {
            background: white;
            margin: -60px 20px 20px;
            padding: 25px;
            border-radius: 28px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 15px 35px rgba(21, 70, 137, 0.12);
            border: 1.5px solid #f1f5f9;
            z-index: 10;
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            background: #eff6ff;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 26px;
        }

        .card-info { flex: 1; }
        .card-info h2 { font-size: 16px; color: var(--text-dark); font-weight: 800; }
        .card-info p { font-size: 11px; color: var(--text-muted); line-height: 1.5; margin-top: 4px; }

        .btn-book {
            background: var(--primary);
            color: white;
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.3s ease;
            text-transform: uppercase;
            box-shadow: 0 8px 15px rgba(21, 70, 137, 0.2);
        }

        .btn-book:hover { 
            background: var(--orange); 
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(239, 132, 93, 0.3);
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 10px 20px;
        }

        .menu-item {
            background: white;
            padding: 24px 20px;
            border-radius: 28px;
            border: 1.5px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .menu-item:hover {
            border-color: var(--primary-light);
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(21, 70, 137, 0.06);
        }

        .menu-item i {
            font-size: 28px;
            color: var(--primary);
            margin-bottom: 15px;
            display: block;
        }

        .menu-item h3 { font-size: 14px; color: var(--text-dark); font-weight: 700; }
        .menu-item p { font-size: 10px; color: var(--text-muted); line-height: 1.5; margin-top: 6px; }

        /* Menu Center (Check Fare) */
        .fare-wrapper {
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .fare-card {
            width: 100%;
            max-width: 240px;
            background: white;
            padding: 20px;
            border-radius: 28px;
            text-align: center;
            border: 1.5px solid #f8fafc;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: 0.3s;
        }

        .fare-card:hover { border-color: var(--orange); }
        .fare-card i { font-size: 28px; color: var(--orange); margin-bottom: 10px; }
        .fare-card h3 { font-size: 14px; color: var(--text-dark); font-weight: 700; }
        .fare-card p { font-size: 10px; color: var(--text-muted); margin-top: 4px; }

    </style>
</head>
<body>

    <div class="app-shell">
        <header class="header-bg">
            <div class="nav-bar">
                <i class="fas fa-chevron-left" onclick="history.back()"></i>
                <h1>Commuter Line</h1>
                <i class="far fa-file-alt"></i>
            </div>
        </header>

      <div class="main-card">
            <div class="icon-circle">
                <i class="fas fa-train-subway"></i>
            </div>
            <div class="card-info">
                <h2>Commuter Line</h2>
                <p>Buying KRL tickets is now more practical right in your hands.</p>
            </div>
            <a href="{{ route('train.commuterL') }}" class="btn-book">BOOK</a>
        </div>

        <div class="menu-grid">
            <div class="menu-item">
                <i class="fas fa-location-dot"></i>
                <h3>Track Train</h3>
                <p>Monitor real-time train positions at every station.</p>
            </div>
            <div class="menu-item">
                <i class="far fa-calendar-check"></i>
                <h3>Train Schedule</h3>
                <p>Check the full schedule for KRL arrivals.</p>
            </div>
        </div>

        <div class="fare-wrapper">
            <div class="fare-card">
                <i class="fas fa-money-bill-transfer"></i>
                <h3>Check Fare</h3>
                <p>Check fares between your destination stations.</p>
            </div>
        </div>
    </div>

</body>
</html>