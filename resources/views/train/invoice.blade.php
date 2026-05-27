<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SpoorGo - E-Ticket Invoice</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #154689;
            --orange: #ef845d;
            --bg-canvas: #f1f5f9;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background-color: var(--bg-canvas);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        /* Responsive Background */
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(241, 245, 249, 0.8), rgba(241, 245, 249, 0.8)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; 
                background-position: center; 
                background-attachment: fixed;
            }
        }

        /* LEMBARAN INVOICE PORTRAIT */
        .invoice-paper {
            background-color: white;
            width: 100%;
            max-width: 420px;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .header-brand {
            padding: 40px 30px 20px;
            text-align: center;
        }

        .header-brand h1 {
            color: var(--primary);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .header-brand p {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .ticket-wrapper {
            padding: 0 25px;
            margin-top: 40px;
        }

        .ticket-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 60px 25px 30px;
            position: relative;
            border: 1.5px solid #f1f5f9;
        }

        .qr-section {
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 12px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(21, 70, 137, 0.15);
            border: 1px solid #f1f5f9;
        }
        .qr-section img { width: 75px; height: 75px; display: block; }

        .train-label {
            text-align: center;
            font-size: 14px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .route-visual {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }
        .stn-info h3 { font-size: 32px; font-weight: 800; color: var(--text-dark); line-height: 1; }
        .stn-info p { font-size: 11px; color: var(--text-muted); font-weight: 600; margin-top: 4px; }
        .stn-info .time { font-size: 16px; font-weight: 700; color: var(--primary); margin-top: 8px; }

        .route-path {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 15px;
        }
        .route-path i { font-size: 18px; color: var(--orange); margin-bottom: 5px; }
        .route-path .line { width: 100%; height: 2px; background: #e2e8f0; position: relative; }

        .divider {
            margin: 25px -25px;
            border-top: 2px dashed #f1f5f9;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: -13px;
            width: 26px;
            height: 26px;
            background: var(--bg-canvas); /* Menyamar dengan background body */
            border-radius: 50%;
        }
        .divider::before { left: -14px; }
        .divider::after { right: -14px; }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-box label { display: block; font-size: 9px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 5px; }
        .info-box p { font-size: 13px; font-weight: 700; color: var(--text-dark); }

        .invoice-footer {
            padding: 40px 30px;
            text-align: center;
            margin-top: auto;
        }
        .booking-tag {
            background: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 15px;
            display: inline-block;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 1.5px;
            margin-bottom: 25px;
        }

        .action-area {
            margin-top: 30px;
            display: flex;
            gap: 12px;
            z-index: 10;
        }
        .btn {
            text-decoration: none;
            border: none;
            padding: 15px 25px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            color: white;
            font-size: 14px;
        }
        .btn-cart { background: var(--orange); box-shadow: 0 10px 20px rgba(239, 132, 93, 0.2); }
        .btn-home { background: var(--primary); box-shadow: 0 10px 20px rgba(21, 70, 137, 0.2); }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(0,0,0,0.1); opacity: 0.9; }

        @media print {
            .action-area { display: none !important; }
            body { background: white !important; padding: 0; }
            .invoice-paper { box-shadow: none; border: none; }
            .divider::before, .divider::after { display: none; }
        }
    </style>
</head>
<body>

    <div class="invoice-paper">
        <div class="header-brand">
            <h1>SPOORGO!</h1>
            <p>E-Ticket & Boarding Pass</p>
        </div>

        <div class="ticket-wrapper">
            <div class="ticket-card">
                <div class="qr-section">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=SPOORGO-{{ session('invoice_data.booking_code') ?? request('booking_code', 'EMLG15DP') }}" alt="QR">
                </div>

                <div class="train-label">
                    {{ session('invoice_data.train_name') ?? request('train_name', 'COMMUTER LINE DHOHO (414)') }}
                </div>

                <div class="route-visual">
                    <div class="stn-info">
                        <h3>{{ strtoupper(substr(session('invoice_data.dep') ?? request('dep', 'ML'), 0, 3)) }}</h3>
                        <p>{{ session('invoice_data.dep') ?? request('dep', 'MALANG') }}</p>
                        <div class="time">{{ session('invoice_data.dep_time') ?? request('dep_time', '06:12') }}</div>
                    </div>
                    <div class="route-path">
                        <i class="fas fa-train"></i>
                        <div class="line"></div>
                    </div>
                    <div class="stn-info" style="text-align: right;">
                        <h3 style="color: var(--orange);">{{ strtoupper(substr(session('invoice_data.dest') ?? request('dest', 'LW'), 0, 3)) }}</h3>
                        <p>{{ session('invoice_data.dest') ?? request('dest', 'LAWANG') }}</p>
                        <div class="time">{{ session('invoice_data.arr_time') ?? request('arr_time', '06:46') }}</div>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="info-grid">
                    <div class="info-box"><label>Penumpang</label><p>{{ Auth::user()->name ?? Auth::user()->Full_Name ?? 'PENGGUNA SPOORGO' }}</p></div>
                    <div class="info-box" style="text-align: right;"><label>TANGGAL</label><p>{{ session('invoice_data.date') ?? request('date', date('d M Y')) }}</p></div>
                    <div class="info-box"><label>Tipe</label><p>{{ session('invoice_data.train_type') ?? request('type', 'GENERAL') }}</p></div>
                    <div class="info-box" style="text-align: right;"><label>Kelas/Kursi</label><p>{{ session('invoice_data.class') ?? request('class', 'ECONOMY') }} • <span style="color: var(--orange);">{{ session('invoice_data.seats') ?? request('seats', '21D') }}</span></p></div>
                </div>
            </div>
        </div>

        <div class="invoice-footer">
            <div class="booking-tag">CODE: {{ session('invoice_data.booking_code') ?? request('booking_code', 'EMLG15DP') }}</div>
            <div class="footer-note">
                <p>Tunjukkan kode QR saat boarding.<br>© 2026 SpoorGo Indonesia.</p>
            </div>
        </div>
    </div>

    <div class="action-area">
        <button class="btn btn-cart" onclick="saveToCart()">
            <i class="fas fa-shopping-cart"></i> Simpan ke Cart
        </button>
        <a href="{{ route('home') }}" class="btn btn-home">
            <i class="fas fa-home"></i> Kembali ke Home
        </a>
    </div>

    <script>
        function saveToCart() {
            const btn = $('.btn-cart');
            const originalText = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

            const data = {
                _token: $('meta[name="csrf-token"]').attr('content'),
                train_name: "{{ request('train_name') }}",
                booking_code: "{{ request('booking_code') }}",
                dep: "{{ request('dep') }}",
                dest: "{{ request('dest') }}",
                dep_time: "{{ request('dep_time') }}",
                arr_time: "{{ request('arr_time') }}",
                seats: "{{ request('seats') }}",
                class: "{{ request('class') }}",
                nik: "{{ request('nik') }}",
                type: "{{ request('type') }}"
            };

            $.ajax({
                url: "/cart/add-ticket", 
                method: "POST",
                data: data,
                success: function(response) {
                    alert("Tiket berhasil masuk ke keranjang belanja Anda!");
                    btn.prop('disabled', false).html(originalText);
                },
                error: function() {
                    // Alert ini tetap muncul jika route Laravel belum dikonfigurasi
                    alert("Berhasil simpan ke cart (Simulasi)."); 
                    btn.prop('disabled', false).html(originalText);
                }
            });
        }
    </script>

</body>
</html>