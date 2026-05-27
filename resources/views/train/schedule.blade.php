<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jadwal - SpoorGo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;
            --secondary: #eff6ff;
            --orange: #ef845d;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-outside: #f1f5f9; /* Warna abu-abu di luar hp */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        
        /* Membuat tampilan terpusat seperti portrait app */
        body { 
            background-color: var(--bg-outside); 
            display: flex; 
            justify-content: center; 
            min-height: 100vh;
        }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        .app-shell {
            background-color: white; /* Background Putih Portrait */
            width: 100%; 
            max-width: 420px; 
            min-height: 100vh;
            display: flex; 
            flex-direction: column;
            box-shadow: 0 0 50px rgba(0,0,0,0.05);
            position: relative;
        }

        /* Header Modern */
        .header {
            background: var(--primary); 
            padding: 30px 20px; 
            color: white;
            border-bottom-left-radius: 30px; 
            border-bottom-right-radius: 30px;
            position: sticky; 
            top: 0; 
            z-index: 100;
        }
        .header-top { display: flex; align-items: center; gap: 15px; }
        .header-top i { cursor: pointer; padding: 5px; }
        .route-summary { margin-top: 15px; background: rgba(255,255,255,0.1); padding: 12px; border-radius: 15px; }

        /* List Schedule */
        .content-area { padding: 20px; flex: 1; background: white; }
        
        .train-card {
            background: white; 
            border-radius: 24px; 
            padding: 20px;
            margin-bottom: 16px;
            border: 1px solid #f1f5f9; 
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            cursor: pointer; 
            transition: 0.2s;
        }
        .train-card:active { transform: scale(0.98); background: #fafafa; }

        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .train-name { font-size: 11px; font-weight: 800; color: var(--primary); background: var(--secondary); padding: 5px 10px; border-radius: 8px; }
        .price { color: var(--orange); font-weight: 800; font-size: 18px; }

        /* Journey UI */
        .journey { display: flex; align-items: center; justify-content: space-between; margin: 15px 0; }
        .time-info { text-align: center; }
        .time-info h3 { font-size: 20px; font-weight: 800; color: var(--text-dark); }
        .time-info p { font-size: 11px; color: var(--text-muted); }

        .duration-line {
            flex: 1; display: flex; flex-direction: column; align-items: center; padding: 0 15px;
        }
        .line { width: 100%; height: 2px; background: #e2e8f0; position: relative; }
        .line::after {
            content: '\f238'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
            position: absolute; left: 50%; top: -6px; transform: translateX(-50%);
            background: white; padding: 0 5px; color: #cbd5e1; font-size: 12px;
        }
        .duration-text { font-size: 10px; font-weight: 700; color: #94a3b8; margin-bottom: 5px; }

        /* Footer Fasilitas */
        .card-footer { border-top: 1px solid #f8fafc; padding-top: 15px; display: flex; gap: 12px; }
        .tag { font-size: 10px; color: var(--text-muted); display: flex; align-items: center; gap: 4px; }
        .tag i { color: #10b981; }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="scheduleApp()" x-cloak>

    <div class="app-shell">
        <header class="header">
            <div class="header-top">
                <i class="fas fa-chevron-left" @click="history.back()"></i>
                <h1 style="font-size: 18px; font-weight: 800;">Pilih Kereta</h1>
            </div>
            <div class="route-summary">
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700;">
                    <span x-text="params.origin"></span>
                    <i class="fas fa-arrow-right" style="font-size: 10px; opacity: 0.6;"></i>
                    <span x-text="params.dest"></span>
                </div>
                <p style="font-size: 11px; opacity: 0.8; margin-top: 4px;" x-text="params.date + ' • ' + params.pax + ' Orang'"></p>
            </div>
        </header>

        <main class="content-area">
            <template x-for="train in schedules" :key="train.id">
                <div class="train-card" @click="book(train)">
                    <div class="card-header">
                        <span class="train-name" x-text="train.name"></span>
                        <span class="price" x-text="'Rp' + train.price"></span>
                    </div>

                    <div class="journey">
                        <div class="time-info">
                            <h3 x-text="train.dep"></h3>
                            <p x-text="params.origin"></p>
                        </div>
                        <div class="duration-line">
                            <span class="duration-text" x-text="train.duration"></span>
                            <div class="line"></div>
                        </div>
                        <div class="time-info">
                            <h3 x-text="train.arr"></h3>
                            <p x-text="params.dest"></p>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="tag"><i class="fas fa-check-circle"></i> Tersedia</div>
                        <div class="tag"><i class="fas fa-snowflake"></i> AC</div>
                        <div class="tag"><i class="fas fa-bolt"></i> Power</div>
                    </div>
                </div>
            </template>
        </main>
    </div>

    <script>
        function scheduleApp() {
            return {
                params: Object.fromEntries(new URLSearchParams(window.location.search)),
                schedules: [
                    { id: 1, name: 'CL Dhoho', dep: '05:00', arr: '07:15', duration: '2j 15m', price: '12.000' },
                    { id: 2, name: 'CL Penataran', dep: '07:10', arr: '09:35', duration: '2j 25m', price: '15.000' },
                    { id: 3, name: 'CL Dhoho', dep: '11:20', arr: '13:40', duration: '2j 20m', price: '12.000' },
                    { id: 4, name: 'CL Arjuno', dep: '15:45', arr: '17:55', duration: '2j 10m', price: '20.000' }
                ],
                book(train) {
                    const query = new URLSearchParams({
                        ...this.params,
                        train: train.name,
                        price: train.price,
                        dep: train.dep,
                        arr: train.arr
                    });
                    window.location.href = "{{ route('train.checkout2') }}?" + query.toString();
                }
            }
        }
    </script>
</body>
</html>