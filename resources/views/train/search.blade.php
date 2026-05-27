<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickets - SPOORGO!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root { 
            --primary: #154689; 
            --primary-light: #2563eb;
            --orange: #ef845d;
            --bg-canvas: #f4f7fa; 
            --text-dark: #1e293b;
            --text-gray: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        body { background: var(--bg-canvas); color: var(--text-dark); }
        
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.7)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }
        .app-container { max-width: 420px; margin: 0 auto; background: #fff; min-height: 100vh; position: relative; box-shadow: 0 0 40px rgba(0,0,0,0.05); }

        .header { 
            padding: 20px 16px; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
        }

        .btn-back {
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 12px; background: #f1f5f9;
            color: var(--primary); text-decoration: none;
        }

        .route-summary .stations { font-size: 15px; font-weight: 800; color: var(--primary); letter-spacing: -0.3px; }
        .route-summary .meta { font-size: 11px; color: var(--text-gray); font-weight: 500; margin-top: 2px; }

        /* Ticket Card List */
        .ticket-list { padding: 12px 0; }
        .ticket-card { 
            margin: 12px 16px; padding: 20px; border-radius: 24px; border: 1px solid #f1f5f9; 
            background: #fff; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.02); position: relative;
        }
        .ticket-card:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(21, 70, 137, 0.08); border-color: var(--primary-light); }

        .class-badge { font-size: 10px; font-weight: 800; padding: 5px 12px; border-radius: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        .eco { background: #f0f4ff; color: #3b82f6; }
        .eks { background: #fffbeb; color: #d97706; }
        .luxury { background: #0f172a; color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); } 
        .bus { background: #f0fdf4; color: #16a34a; } 

        .timeline { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; position: relative; }
        .time-node { font-size: 18px; font-weight: 800; color: var(--text-dark); }
        .station-node { font-size: 11px; color: var(--text-gray); font-weight: 600; text-transform: uppercase; margin-top: 2px; }
        .line-connector { flex-grow: 1; height: 2px; background: #e2e8f0; margin: 0 15px; position: relative; top: -8px; border-radius: 2px; }
        .line-connector::after {
            content: '\f239'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
            position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);
            background: white; padding: 0 8px; color: #cbd5e1; font-size: 12px;
        }

        /* Modal / Bottom Sheet */
        .modal-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 10000; display: flex; align-items: flex-end; justify-content: center; backdrop-filter: blur(8px); }
        .bottom-sheet { background: white; width: 100%; max-width: 420px; border-radius: 32px 32px 0 0; padding: 28px 24px; animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }

        .info-box { background: #f8fafc; padding: 18px; border-radius: 20px; margin: 20px 0; border: 1px solid #edf2f7; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; }
        .facility-tag { font-size: 11px; font-weight: 600; background: white; border: 1px solid #e2e8f0; padding: 6px 14px; border-radius: 12px; color: #475569; display: inline-block; margin: 0 6px 8px 0; }

        .btn-primary { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: white; border: none; padding: 18px 24px; border-radius: 20px; font-weight: 800; font-size: 15px; cursor: pointer; width: 100%; transition: all 0.3s; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="ticketApp()" x-cloak>

<div class="app-container">
    <header class="header">
        <a href="javascript:history.back()" class="btn-back"><i class="fas fa-chevron-left"></i></a>
        <div class="route-summary">
            <div class="stations">
                <span x-text="dep"></span> 
                <i class="fas fa-long-arrow-alt-right" style="margin: 0 6px; opacity: 0.5;"></i> 
                <span x-text="dest"></span>
            </div>
            <div class="meta">
                <i class="far fa-calendar-alt" style="margin-right: 4px;"></i>
                <span x-text="displayDate"></span> • <span x-text="pax"></span> Passengers
            </div>
        </div>
    </header>

    <div class="ticket-list">
        <template x-if="trainOptions.length === 0">
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-train" style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px;"></i>
                <h3 style="font-weight: 800; color: var(--text-dark); margin-bottom: 8px;">No Schedules Found</h3>
                <p style="color: var(--text-gray); font-size: 14px;">No train schedules available for this route.<br>Please try different stations or check back later.</p>
                <a href="javascript:history.back()" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: var(--primary); color: white; border-radius: 12px; text-decoration: none; font-weight: 600;">Go Back</a>
            </div>
        </template>
        <template x-for="train in trainOptions" :key="train.id">
            <div class="ticket-card" @click="selectTrain(train)">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <span :class="'class-badge ' + train.classKey" x-text="train.className"></span>
                    <span style="font-weight:800; color:var(--primary); font-size:18px;" x-text="formatRupiah(train.price)"></span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 4px;">
                    <div style="font-weight:800; font-size:16px; color:var(--text-dark);" x-text="train.name"></div>
                    <div style="font-size:11px; color:var(--text-gray); font-weight:600;" x-text="train.duration"></div>
                </div>
                <div class="timeline">
                    <div>
                        <div class="time-node" x-text="train.depTime"></div>
                        <div class="station-node" x-text="dep"></div>
                    </div>
                    <div class="line-connector"></div>
                    <div style="text-align: right;">
                        <div class="time-node" x-text="train.arrTime"></div>
                        <div class="station-node" x-text="dest"></div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <template x-if="showDetail">
        <div class="modal-overlay" @click="showDetail = false">
            <div class="bottom-sheet" @click.stop>
                <div style="width:40px; height:5px; background:#e2e8f0; border-radius:10px; margin: 0 auto 24px;"></div>
                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 8px;">
                    <div>
                        <h2 style="font-size:22px; font-weight:800; color:var(--text-dark);" x-text="selectedTrain.name"></h2>
                        <p style="font-size:13px; color:var(--text-gray); margin-top: 4px;">Train No. <span x-text="selectedTrain.trainNo" style="font-weight:700; color: var(--text-dark);"></span></p>
                    </div>
                    <span :class="'class-badge ' + selectedTrain.classKey" x-text="selectedTrain.className"></span>
                </div>

                <div class="info-box">
                    <div class="info-row">
                        <span style="color:var(--text-gray); font-weight:500;">Subclass</span>
                        <span style="font-weight:700; color: var(--primary);" x-text="selectedTrain.subClass"></span>
                    </div>
                    <div class="info-row" style="margin-bottom: 0;">
                        <span style="color:var(--text-gray); font-weight:500;">Availability</span>
                        <span style="font-weight:700; color:#ef4444;" x-text="selectedTrain.seats + ' Seats Left'"></span>
                    </div>
                </div>

                <h3 style="font-size:14px; font-weight:800; color:var(--text-dark); margin-bottom:12px;">Travel Facilities</h3>
                <div style="margin-bottom:30px; display: flex; flex-wrap: wrap;">
                    <template x-for="feat in selectedTrain.features">
                        <span class="facility-tag"><i class="fas fa-check-circle" style="color: #10b981; margin-right: 5px;"></i><span x-text="feat"></span></span>
                    </template>
                </div>

                <div style="padding-top:20px; border-top:1px solid #f1f5f9; display: flex; align-items: center; gap: 20px;">
                    <div style="flex: 1;">
                        <p style="font-size:10px; color:var(--text-gray); font-weight:700; text-transform: uppercase;">Total Price</p>
                        <p style="font-size:22px; font-weight:800; color:var(--primary);" x-text="formatRupiah(selectedTrain.price * pax)"></p>
                    </div>
                    <button @click="goToSeats()" class="btn-primary" style="flex: 1.5;">SELECT SEAT</button>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
function ticketApp() {
    const params = new URLSearchParams(window.location.search);
    return {
        dep: params.get('dep') || '{{ $departure ?? "Origin" }}',
        dest: params.get('dest') || '{{ $destination ?? "Destination" }}',
        pax: parseInt(params.get('pax')) || {{ $pax ?? 1 }},
        rawDate: params.get('date') || '{{ $date ?? "" }}', 
        trainType: '{{ $type ?? "Local" }}',
        
        get displayDate() {
            if (!this.rawDate) return 'Select Date';
            const d = new Date(this.rawDate);
            return isNaN(d) ? this.rawDate : d.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
        },

        showDetail: false,
        selectedTrain: null,
        
        // Dynamic data from database
        trainOptions: @json($schedules ?? []).map((t, idx) => ({
            id: t.id || idx + 1,
            name: t.name,
            trainNo: t.number,
            className: '{{ $type }}',
            classKey: '{{ $type == "Intercity" ? "eks" : "eco" }}',
            subClass: '{{ $type == "Intercity" ? "A" : "C" }}',
            price: parseInt(String(t.price_raw || t.price || 0).replace(/\./g, '')),
            depTime: t.dep,
            arrTime: t.arr,
            duration: t.duration,
            seats: 50,
            features: ['AC', 'Power Outlet', 'Toilet']
        })),

        selectTrain(train) {
            this.selectedTrain = train;
            this.showDetail = true;
        },

        goToSeats() {
            if (!this.selectedTrain) return;
            
            const query = new URLSearchParams({
                date: this.rawDate,
                train_name: this.selectedTrain.name,
                train_no: this.selectedTrain.trainNo,
                class: this.selectedTrain.className,
                price: this.selectedTrain.price,
                dep: this.dep,
                dest: this.dest,
                dep_time: this.selectedTrain.depTime,
                arr_time: this.selectedTrain.arrTime,
                schedule_id: this.selectedTrain.id,
                pax: this.pax
            });
    
          window.location.href = "{{ route('train.seats') }}?" + query.toString();
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }
    }
}
</script>
</body>
</html>