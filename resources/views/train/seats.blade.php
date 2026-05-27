<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seat - SPOORGO!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root { 
            --primary: #154689; 
            --primary-light: #eef2f7;
            --accent: #fb923c;
            --danger: #ef4444;
            --bg-body: #f1f5f9;
            --text-dark: #0f172a;
            --text-gray: #64748b;
        }

        /* Base Setup */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-body); color: var(--text-dark); overflow-x: hidden; }
        
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.7)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        .app-container { 
            max-width: 450px; margin: 0 auto; background: white; min-height: 100vh; 
            display: flex; flex-direction: column; position: relative;
            box-shadow: 0 0 40px rgba(0,0,0,0.05);
        }

        /* Header */
        .header { 
            padding: 20px; background: white; display: flex; align-items: center; gap: 16px; 
            position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #f1f5f9;
        }
        .back-btn { 
            width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
            border-radius: 12px; background: var(--primary-light); color: var(--primary); 
            text-decoration: none; transition: all 0.3s ease;
        }
        .back-btn:hover { background: var(--primary); color: white; transform: translateX(-3px); }

        /* Coach Navigation */
        .coach-selector {
            display: flex; gap: 12px; padding: 16px 20px; overflow-x: auto; scrollbar-width: none;
            background: white; border-bottom: 1px solid #f1f5f9;
        }
        .coach-selector::-webkit-scrollbar { display: none; }
        .coach-pill {
            padding: 8px 16px; border-radius: 12px; background: var(--primary-light);
            color: var(--text-gray); font-size: 13px; font-weight: 700; white-space: nowrap; 
            cursor: pointer; transition: all 0.3s ease; border: 1px solid transparent;
        }
        .coach-pill.active { background: var(--primary); color: white; }
        .coach-pill:not(.active):hover { border-color: var(--primary); color: var(--primary); background: white; }

        /* Train Info Card */
        .info-card {
            margin: 16px 20px; padding: 20px; border-radius: 24px;
            background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%);
            color: white; position: relative; overflow: hidden;
            box-shadow: 0 10px 20px rgba(21, 70, 137, 0.15);
        }

        /* Layout Area */
        .train-container {
            flex-grow: 1; background: #f8fafc; margin: 0 12px 160px; border-radius: 40px 40px 0 0;
            padding: 30px 20px; border: 2px solid #fff; box-shadow: inset 0 2px 10px rgba(0,0,0,0.02);
        }
        
        .cabin-front {
            width: 100%; height: 12px; background: #e2e8f0; border-radius: 10px;
            margin-bottom: 35px; position: relative;
        }
        .cabin-front::before {
            content: 'FRONT'; position: absolute; top: -20px; left: 50%;
            transform: translateX(-50%); font-size: 10px; font-weight: 800; color: #cbd5e1; letter-spacing: 2px;
        }

        .seat-grid { 
            display: grid; grid-template-columns: repeat(2, 1fr) 50px repeat(2, 1fr); 
            gap: 12px; align-items: center; 
        }
        .aisle-number { font-size: 12px; font-weight: 800; color: #94a3b8; text-align: center; }

        /* Seats Styling & Interaction */
        .seat {
            aspect-ratio: 1/1; background: white; border: 2px solid #e2e8f0;
            border-radius: 14px; display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative; box-shadow: 0 4px 0 #e2e8f0;
        }
        
        .seat.available:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(21, 70, 137, 0.1);
            background: var(--primary-light);
        }
        
        .seat.selected { 
            background: var(--primary) !important; border-color: var(--primary) !important; 
            color: white !important; box-shadow: 0 4px 0 #0d2b54;
        }

        .seat.selected:hover {
            background: var(--danger) !important;
            border-color: var(--danger) !important;
            box-shadow: 0 6px 0 #b91c1c;
            transform: translateY(-2px);
        }

        .seat.filled { 
            background: #cbd5e1; border-color: #cbd5e1; color: #f1f5f9; 
            cursor: not-allowed; box-shadow: 0 4px 0 #94a3b8;
        }

        /* Bottom Action Bar */
        .action-bar {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%);
            width: 100%; max-width: 450px; background: white;
            padding: 20px 24px 34px; border-radius: 30px 30px 0 0;
            box-shadow: 0 -15px 30px rgba(0,0,0,0.08); z-index: 2000;
        }

        .btn-confirm {
            width: 100%; background: var(--primary); color: white; border: none;
            padding: 16px; border-radius: 18px; font-weight: 800; font-size: 16px;
            cursor: pointer; transition: all 0.3s ease; display: flex; 
            justify-content: space-between; align-items: center;
        }
        .btn-confirm:not(:disabled):hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(21, 70, 137, 0.2);
        }
        .btn-confirm:disabled { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="seatApp()" x-cloak>

<div class="app-container">
    <header class="header">
        <a href="javascript:history.back()" class="back-btn"><i class="fas fa-chevron-left"></i></a>
        <div>
            <h1 style="font-size: 18px; font-weight: 800; letter-spacing: -0.5px;">Select Seat</h1>
            <p style="font-size: 12px; color: var(--text-gray);" x-text="trainData.name"></p>
        </div>
    </header>

    <div class="coach-selector">
        <template x-for="coach in ['ECONOMY 1', 'ECONOMY 2', 'ECONOMY 3', 'ECONOMY 4', 'ECONOMY 5']">
            <div class="coach-pill" 
                 :class="coach === 'ECONOMY 4' ? 'active' : ''" 
                 x-text="coach"></div>
        </template>
    </div>

    <div class="info-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <p style="font-size: 10px; font-weight: 800; opacity: 0.7; letter-spacing: 1px; margin-bottom: 4px;">TRAVEL ROUTE</p>
                <h2 style="font-size: 20px; font-weight: 800;">
                    <span x-text="trainData.origin"></span> 
                    <i class="fas fa-arrow-right" style="font-size: 14px; margin: 0 8px; opacity: 0.5;"></i> 
                    <span x-text="trainData.destination"></span>
                </h2>
                <p style="font-size: 12px; margin-top: 4px; font-weight: 500;">Economy Class • <span x-text="trainData.pax"></span> Passengers</p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 18px; font-weight: 800;" x-text="trainData.depTime"></p>
                <p style="font-size: 11px; opacity: 0.7; font-weight: 600;">WIB</p>
            </div>
        </div>
    </div>

    <div class="legend" style="display: flex; justify-content: center; gap: 20px; padding: 10px 0 20px; font-size: 11px; font-weight: 700; color: var(--text-gray);">
        <div style="display: flex; align-items: center; gap: 6px;"><div style="width: 12px; height: 12px; border-radius: 4px; border: 2px solid #e2e8f0; background: #fff;"></div> Available</div>
        <div style="display: flex; align-items: center; gap: 6px;"><div style="width: 12px; height: 12px; border-radius: 4px; background: var(--primary);"></div> Selected</div>
        <div style="display: flex; align-items: center; gap: 6px;"><div style="width: 12px; height: 12px; border-radius: 4px; background: #cbd5e1;"></div> Occupied</div>
    </div>

    <div class="train-container">
        <div class="cabin-front"></div>
        
        <div class="seat-grid">
            <div class="aisle-number" style="margin-bottom: 10px;">A</div>
            <div class="aisle-number" style="margin-bottom: 10px;">B</div>
            <div></div> 
            <div class="aisle-number" style="margin-bottom: 10px;">C</div>
            <div class="aisle-number" style="margin-bottom: 10px;">D</div>

            <template x-for="row in rows" :key="row">
                <template x-for="col in columns" :key="col">
                    <div style="display: contents;">
                        <template x-if="col === 'aisle'">
                            <div class="aisle-number" x-text="row"></div>
                        </template>
                        <template x-if="col !== 'aisle'">
                            <div 
                                class="seat" 
                                :class="getSeatStatus(row + col)"
                                @click="toggleSeat(row + col)"
                                x-text="row + col">
                            </div>
                        </template>
                    </div>
                </template>
            </template>
        </div>
    </div>

    <div class="action-bar">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div>
                <p style="font-size: 12px; color: var(--text-gray); font-weight: 600;">Selected Seat</p>
                <p style="font-size: 15px; font-weight: 800; color: var(--primary);" 
                    x-text="selectedSeats.length > 0 ? selectedSeats.join(', ') : 'Select Seat'"></p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 12px; color: var(--text-gray); font-weight: 600;">Pax Status</p>
                <p style="font-size: 15px; font-weight: 800;">
                    <span :style="selectedSeats.length == trainData.pax ? 'color: #10b981' : 'color: var(--accent)'" x-text="selectedSeats.length"></span> 
                    / <span x-text="trainData.pax"></span>
                </p>
            </div>
        </div>

        <button class="btn-confirm" 
                :disabled="selectedSeats.length != trainData.pax" 
                @click="processToCheckout()">
            <span x-text="selectedSeats.length == trainData.pax ? 'Proceed to Payment' : 'Pick ' + (trainData.pax - selectedSeats.length) + ' More Seats'"></span>
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>

<script>
function seatApp() {
    const params = new URLSearchParams(window.location.search);
    
    return {
        trainData: {
            name: params.get('train_name') || 'KA Penataran',
            pax: parseInt(params.get('pax')) || 2, 
            origin: params.get('dep') || 'SGU',
            destination: params.get('dest') || 'ML',
            depTime: params.get('dep_time') || '07:15',
        },
        
        rows: Array.from({length: 14}, (_, i) => i + 1),
        columns: ['A', 'B', 'aisle', 'C', 'D'],
        
        filledSeats: @json($occupiedSeats ?? []), 
        selectedSeats: [],

        getSeatStatus(id) {
            if (this.filledSeats.includes(id)) return 'filled';
            if (this.selectedSeats.includes(id)) return 'selected';
            return 'available';
        },

        toggleSeat(id) {
            if (this.filledSeats.includes(id)) return;

            if (this.selectedSeats.includes(id)) {
                this.selectedSeats = this.selectedSeats.filter(s => s !== id);
            } else if (this.selectedSeats.length < this.trainData.pax) {
                this.selectedSeats.push(id);
                
                if (window.navigator.vibrate) window.navigator.vibrate(40);
            }
        },

        processToCheckout() {
            const finalParams = new URLSearchParams({
                ...Object.fromEntries(params),
                seats: this.selectedSeats.join(',')
            });
            window.location.href = "{{ route('train.checkout') }}?" + finalParams.toString();
        }
    }
}
</script>

</body>
</html>