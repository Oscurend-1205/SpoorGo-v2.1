<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation - SPOORGO!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root { 
            --primary: #154689; 
            --primary-light: #2563eb;
            --primary-soft: #eef2f7;
            --success: #10b981;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-gray: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-light); color: var(--text-dark); }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }
        
        .app-container { 
            max-width: 450px; margin: 0 auto; background: white; min-height: 100vh; 
            display: flex; flex-direction: column; position: relative;
            box-shadow: 0 0 40px rgba(0,0,0,0.05);
        }

        .header { 
            padding: 20px; background: white; display: flex; align-items: center; gap: 16px; 
            position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #f1f5f9;
        }
        .back-btn { 
            width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
            border-radius: 12px; background: var(--primary-soft); color: var(--primary); text-decoration: none;
            transition: 0.2s;
        }
        .back-btn:hover { background: #e2e8f0; transform: translateX(-3px); }

        .content { padding: 20px; flex-grow: 1; padding-bottom: 140px; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .section-title { font-size: 11px; font-weight: 800; color: var(--text-gray); text-transform: uppercase; letter-spacing: 0.5px; }

        .ticket-card {
            background: white; border: 1px solid #e2e8f0; border-radius: 24px; padding: 24px; margin-bottom: 24px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04); position: relative;
        }
        
        .ticket-card::after, .ticket-card::before {
            content: ''; position: absolute; width: 20px; height: 20px; background: var(--bg-light); border-radius: 50%; top: 50%; transform: translateY(-50%);
        }
        .ticket-card::after { left: -11px; border-right: 1px solid #e2e8f0; }
        .ticket-card::before { right: -11px; border-left: 1px solid #e2e8f0; }

        .category-badge { font-size: 10px; padding: 4px 12px; border-radius: 20px; font-weight: 800; background: var(--primary-soft); color: var(--primary); }

        .route-visual { display: flex; justify-content: space-between; align-items: center; margin: 20px 0; position: relative; }
        .route-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); z-index: 2; border: 2px solid white; outline: 1px solid var(--primary); }
        .route-line { position: absolute; left: 10px; right: 10px; height: 1px; border-top: 2px dashed #cbd5e1; z-index: 1; }

        .station-info h3 { font-size: 20px; font-weight: 800; color: var(--text-dark); }
        .station-info p { font-size: 12px; color: var(--text-gray); font-weight: 600; }

        .detail-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; padding: 8px 16px; margin-bottom: 24px; }
        .detail-item { display: flex; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid #f1f5f9; }
        .detail-item:last-child { border-bottom: none; }
        
        .price-summary { 
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); 
            color: white; border-radius: 24px; padding: 24px; 
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
        }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; opacity: 0.8; }
        .total-row { 
            margin-top: 15px; padding-top: 15px; border-top: 1px dashed rgba(255,255,255,0.2);
            display: flex; justify-content: space-between; align-items: center;
        }

        .footer-action {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%);
            width: 100%; max-width: 450px; background: white; padding: 20px 24px 34px;
            border-radius: 30px 30px 0 0; box-shadow: 0 -15px 30px rgba(0,0,0,0.06); z-index: 1000;
        }

        .btn-pay {
            width: 100%; 
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); 
            color: white; border: none; padding: 18px;
            border-radius: 20px; font-size: 16px; font-weight: 800; cursor: pointer;
            display: flex; justify-content: center; align-items: center; gap: 12px; 
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 20px rgba(21, 70, 137, 0.3);
            position: relative; overflow: hidden;
        }

        .btn-pay::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        .btn-pay:hover::before { left: 100%; }
        .btn-pay:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 25px rgba(21, 70, 137, 0.4);
            filter: brightness(1.1);
        }
        .btn-pay:active { transform: translateY(0) scale(0.98); }
        .btn-pay:disabled {
            background: #94a3b8;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .icon-lock { font-size: 14px; opacity: 0.9; }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="checkoutApp()" x-cloak>

<div class="app-container">
    <header class="header">
        <a href="javascript:history.back()" class="back-btn"><i class="fas fa-chevron-left"></i></a>
        <h1 style="font-size: 18px; font-weight: 800;">Order Confirmation</h1>
    </header>

    <div class="content">
        <div class="section-header">
            <span class="section-title">Trip Details</span>
            <span class="category-badge" x-text="data.type"></span>
        </div>
        
        <div class="ticket-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="font-weight: 800; font-size: 16px; color: var(--primary);">
                    <i class="fas fa-train" style="margin-right: 8px;"></i>
                    <span x-text="data.train_name"></span>
                </div>
                <div class="category-badge" x-text="data.class"></div>
            </div>

            <div class="route-visual">
                <div class="route-dot"></div>
                <div class="route-line"></div>
                <div class="route-dot"></div>
            </div>

            <div style="display: flex; justify-content: space-between;">
                <div class="station-info">
                    <h3 x-text="data.dep_time"></h3>
                    <p x-text="data.dep"></p>
                </div>
                <div class="station-info" style="text-align: right;">
                    <h3 x-text="data.arr_time"></h3>
                    <p x-text="data.dest"></p>
                </div>
            </div>

            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; background: var(--primary-soft); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                    <i class="far fa-calendar-alt"></i>
                </div>
                <div>
                    <p style="font-size: 10px; color: var(--text-gray); font-weight: 700; text-transform: uppercase;">Departure Schedule</p>
                    <span style="font-size: 14px; font-weight: 800; color: var(--text-dark);" x-text="data.date"></span>
                </div>
            </div>
        </div>

        <div class="section-title" style="margin-bottom: 12px;">Passenger & Seat Data</div>
        <div class="detail-card">
            <template x-for="(seat, index) in seatsArray" :key="index">
                <div class="detail-item">
                    <div>
                        <p style="font-size: 14px; font-weight: 800; color: var(--text-dark);" x-text="'Passenger ' + (index + 1)"></p>
                        <p style="font-size: 11px; color: var(--text-gray); font-weight: 600;">Adult (General)</p>
                    </div>
                    <div style="text-align: right;">
                        <span style="background: var(--primary-soft); color: var(--primary); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 800;" x-text="seat"></span>
                    </div>
                </div>
            </template>
        </div>

        <div class="section-title" style="margin-bottom: 12px;">Payment Summary</div>
        <div class="price-summary">
            <div class="price-row">
                <span x-text="'Ticket Price (x' + data.pax + ')'"></span>
                <span x-text="formatCurrency(data.price * data.pax)"></span>
            </div>
            <div class="price-row">
                <span>Service Fee</span>
                <span style="color: var(--success); font-weight: 800;">Free</span>
            </div>
            <div class="total-row">
                <div>
                    <p style="font-size: 11px; opacity: 0.7;">Total Payment</p>
                    <h2 style="font-size: 24px; font-weight: 800;" x-text="formatCurrency(data.price * data.pax)"></h2>
                </div>
                <i class="fas fa-shield-alt" style="font-size: 24px; color: var(--success); opacity: 0.8;"></i>
            </div>
        </div>
    </div>

    <div class="footer-action">
        <button type="button" class="btn-pay" @click.prevent="confirmPay()" :disabled="loading">
            <span x-show="!loading" class="icon-lock"><i class="fas fa-lock"></i></span>
            <span x-text="loading ? 'PROCESSING TRANSACTION...' : 'PAY NOW'"></span>
            <i class="fas fa-circle-notch fa-spin" x-show="loading"></i>
        </button>
        <p style="text-align: center; font-size: 10px; color: var(--text-gray); margin-top: 12px; font-weight: 600;">
            <i class="fas fa-shield-check" style="color: var(--success);"></i> Encrypted & Secure Payment
        </p>
    </div>
</div>

<script>
function checkoutApp() {
    return {
        loading: false,
        data: {
            type: 'Intercity',
            date: '',
            train_name: '',
            dep: '',
            dest: '',
            dep_time: '',
            arr_time: '',
            pax: 1,
            class: '',
            price: 0,
            seats: ''
        },

        init() {
            const params = new URLSearchParams(window.location.search);
            const rawDate = params.get('date'); 
            if (rawDate) {
                const parts = rawDate.split('-');
                if (parts.length === 3) {
                    const d = new Date(parts[0], parseInt(parts[1]) - 1, parts[2]);
                    this.data.date = d.toLocaleDateString('en-US', { 
                        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' 
                    });
                } else {
                    this.data.date = rawDate;
                }
            }

            this.data.train_name = params.get('train_name') || 'No Train Selected';
            this.data.dep = params.get('dep') || 'Origin';
            this.data.dest = params.get('dest') || 'Destination';
            this.data.dep_time = params.get('dep_time') || '--:--';
            this.data.arr_time = params.get('arr_time') || '--:--';
            this.data.pax = parseInt(params.get('pax')) || 1;
            this.data.price = parseInt(params.get('price')) || 0;
            this.data.class = params.get('class') || 'Economy';
            this.data.type = params.get('type') || 'Intercity';
            this.data.schedule_id = params.get('schedule_id');

            const rawSeats = params.get('seats');
            if (rawSeats) {
                this.data.seats = rawSeats;
            } else {
                let autoSeats = [];
                for(let i=1; i <= this.data.pax; i++) { 
                    autoSeats.push(`${this.data.class} 1 / ${i}B`); 
                }
                this.data.seats = autoSeats.join(',');
            }
        },

        get seatsArray() {
            return this.data.seats ? this.data.seats.split(',') : [];
        },

        formatCurrency(n) {
            return new Intl.NumberFormat('id-ID', { 
                style: 'currency', 
                currency: 'IDR', 
                minimumFractionDigits: 0 
            }).format(n).replace('Rp', 'IDR ');
        },

        confirmPay() {
            this.loading = true;
            const btn = document.querySelector('.btn-pay');
            
            // Prepare FormData
            const formData = new FormData();
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('train_type', this.data.type.toLowerCase());
            formData.append('price', this.data.price * this.data.pax);
            formData.append('train_name', this.data.train_name);
            formData.append('dep', this.data.dep);
            formData.append('dest', this.data.dest);
            formData.append('dep_time', this.data.dep_time);
            formData.append('arr_time', this.data.arr_time);
            formData.append('date', this.data.date);
            formData.append('seats', this.data.seats);
            formData.append('class', this.data.class);
            formData.append('pax', this.data.pax);
            formData.append('schedule_id', this.data.schedule_id);
            formData.append('booking_code', Math.random().toString(36).substring(2, 10).toUpperCase());

            fetch("{{ route('ticket.purchase') }}", {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Payment Success UI
                    this.loading = false; // Stop spinner but keep disabled logic if needed or override btn
                    
                    // Manually update button style for success state
                    btn.innerHTML = '<i class="fas fa-check-circle"></i> PAYMENT SUCCESSFUL';
                    btn.style.background = '#10b981'; // Green color variable
                    btn.disabled = true;

                    // Redirect after delay
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Transaction failed');
                }
            })
            .catch(error => {
                this.loading = false;
                alert('Payment Failed: ' + error.message);
                console.error('Error:', error);
            });
        }
    }
}
</script>
</body>
</html>