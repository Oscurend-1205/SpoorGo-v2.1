<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intercity Train - SPOORGO!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        :root { 
            --primary-blue: #154689; 
            --primary-light: #eef2f7;
            --orange-accent: #ef845d;
            --text-dark: #1e293b; 
            --text-gray: #64748b; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; color: var(--text-dark); }
        
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        .app-container { 
            max-width: 420px; margin: 0 auto; background: #fff; min-height: 100vh; 
            position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.1); overflow: hidden;
        }

        .v-background { 
            position: absolute; top: 0; width: 100%; height: 320px; 
            background: linear-gradient(135deg, var(--primary-blue) 0%, #2563eb 100%); 
            border-radius: 0 0 40px 40px; z-index: 1; 
        }
        
        .header { position: relative; padding: 40px 24px 60px; color: white; z-index: 10; }
        .header h1 { font-size: 26px; font-weight: 800; }

        .main-card { 
            background: white; margin: -30px 20px 0; border-radius: 30px; 
            padding: 28px 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            position: relative; z-index: 20; 
        }

        /* Input Styling */
        .route-wrapper { position: relative; margin-bottom: 24px; }
        .route-line { position: absolute; left: 14px; top: 35px; bottom: 35px; width: 2px; border-left: 2px dashed #e2e8f0; z-index: 1; }
        .route-input { display: flex; align-items: center; gap: 15px; padding: 12px 0; cursor: pointer; position: relative; z-index: 2; transition: 0.2s; }
        .route-input:active { opacity: 0.6; transform: translateX(5px); }
        .dot { width: 12px; height: 12px; border-radius: 50%; background: white; border: 3px solid var(--primary-blue); }
        .dot.destination { border-color: var(--orange-accent); }

        /* UPGRADED SWAP BUTTON */
        .swap-btn { 
            position: absolute; right: 0; top: 50%; transform: translateY(-50%); 
            width: 44px; height: 44px; background: white; border-radius: 14px; 
            display: flex; align-items: center; justify-content: center; 
            color: var(--primary-blue); border: 2px solid var(--primary-light); 
            z-index: 5; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            cursor: pointer;
        }
        .swap-btn:hover { border-color: var(--primary-blue); transform: translateY(-50%) rotate(180deg); }
        .swap-btn:active { transform: translateY(-50%) scale(0.9); }

        /* UPGRADED FEATURE CARDS */
        .feature-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
        .small-card { 
            background: #f8fafc; padding: 16px; border-radius: 20px; cursor: pointer; 
            border: 1.5px solid transparent; transition: all 0.3s ease;
        }
        .small-card:hover { background: white; border-color: var(--primary-blue); box-shadow: 0 8px 15px rgba(21, 70, 137, 0.05); }
        .small-card:active { transform: scale(0.97); }

        .label-text { font-size: 11px; color: var(--text-gray); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .value-text { font-size: 14px; color: var(--text-dark); font-weight: 700; margin-top: 2px; }

        /* UPGRADED SEARCH BUTTON */
        .btn-search { 
            width: 100%; 
            background: linear-gradient(135deg, var(--primary-blue) 0%, #2563eb 100%); 
            color: white; padding: 18px; border-radius: 20px; font-size: 16px; 
            font-weight: 800; border: none; cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 20px rgba(21, 70, 137, 0.25);
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-search:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(21, 70, 137, 0.35); filter: brightness(1.1); }
        .btn-search:active { transform: translateY(1px) scale(0.98); }

        /* MODALS & SHEETS */
        .modal-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 10000; display: flex; align-items: flex-end; justify-content: center; backdrop-filter: blur(4px); }
        .bottom-sheet { background: white; width: 100%; max-width: 420px; border-radius: 32px 32px 0 0; padding: 24px; animation: slideUp 0.3s ease-out; }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }

        /* COUNTER BUTTONS */
        .counter-btn {
            width: 40px; height: 40px; border-radius: 12px; border: 1.5px solid #e2e8f0; 
            background: white; font-size: 18px; font-weight: 600; color: var(--primary-blue);
            transition: all 0.2s ease; cursor: pointer;
        }
        .counter-btn:hover { background: var(--primary-blue); color: white; border-color: var(--primary-blue); }
        .counter-btn:active { transform: scale(0.9); }

        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
        .calendar-day { aspect-ratio: 1/1; display: flex; align-items: center; justify-content: center; font-size: 14px; border-radius: 12px; cursor: pointer; font-weight: 500; transition: 0.2s; }
        .calendar-day.selected { background: var(--primary-blue) !important; color: white !important; font-weight: 700; transform: scale(1.1); box-shadow: 0 5px 10px rgba(21, 70, 137, 0.2); }
        .calendar-day.disabled { opacity: 0.3; cursor: not-allowed; background: #e2e8f0; color: #94a3b8; }
        .calendar-day:hover:not(.selected):not(.disabled) { background: var(--primary-light); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="trainBooking()" x-cloak>

<div class="app-container">
    <div class="v-background"></div>

    <header class="header">
        <a href="javascript:history.back()" style="color:white; font-size: 20px;"><i class="fas fa-arrow-left"></i></a>
        <div style="margin-top:20px;">
            <h1>Intercity Train</h1>
            <p style="opacity: 0.8; font-size: 14px;">Find your intercity train routes</p>
        </div>
    </header>

    <main class="main-card">
        <div class="route-wrapper">
            <div class="route-line"></div>
            <div class="route-input" @click="openStationModal('departure')">
                <div class="dot"></div>
                <div><p class="label-text">Origin</p><p class="value-text" x-text="departure"></p></div>
            </div>
            <div class="route-input" @click="openStationModal('destination')">
                <div class="dot destination"></div>
                <div><p class="label-text">Destination</p><p class="value-text" x-text="destination"></p></div>
            </div>
            <button class="swap-btn" @click="swapStations()"><i class="fas fa-exchange-alt fa-rotate-90"></i></button>
        </div>

        <div class="feature-grid">
            <div class="small-card" @click="showCalendar = true">
                <p class="label-text">Departure Date</p>
                <p class="value-text" x-text="formatDateDisplay()"></p>
            </div>
            <div class="small-card" @click="showPassenger = true">
                <p class="label-text">Passenger</p>
                <p class="value-text"><span x-text="adults"></span> Adult(s)</p>
            </div>
        </div>

        <button type="button" class="btn-search" @click="searchSchedule()">
            <i class="fas fa-search"></i>
            <span>Search Schedule</span>
        </button>
    </main>

    <template x-if="showCalendar">
        <div class="modal-overlay" @click="showCalendar = false">
            <div class="bottom-sheet" @click.stop>
                <div style="width: 40px; height: 5px; background: #e2e8f0; border-radius: 10px; margin: 0 auto 20px;"></div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                    <button @click="changeMonth(-1)" class="counter-btn" style="border:none;"><i class="fas fa-chevron-left"></i></button>
                    <h3 style="font-weight:800; font-size:18px;" x-text="monthNames[currentMonth] + ' ' + currentYear"></h3>
                    <button @click="changeMonth(1)" class="counter-btn" style="border:none;"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="calendar-grid">
                    <template x-for="name in ['S','M','T','W','T','F','S']">
                        <div class="day-name" style="font-size:12px; font-weight:700; color:var(--text-gray); margin-bottom:8px;" x-text="name"></div>
                    </template>
                    <template x-for="blank in blankDays"><div></div></template>
                    <template x-for="day in daysInMonth">
                        <div class="calendar-day" 
                             :class="{'selected': isDateSelected(day), 'disabled': isPastDate(day)}" 
                             @click="selectDate(day)" 
                             x-text="day"></div>
                    </template>
                </div>
            </div>
        </div>
    </template>

    <template x-if="showPassenger">
        <div class="modal-overlay" @click="showPassenger = false">
            <div class="bottom-sheet" @click.stop>
                <div style="width: 40px; height: 5px; background: #e2e8f0; border-radius: 10px; margin: 0 auto 20px;"></div>
                <h3 style="margin-bottom: 25px; font-weight: 800; font-size: 18px;">Select Passengers</h3>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <p style="font-weight:700; color: var(--text-dark);">Adult</p>
                        <p style="font-size:12px; color: var(--text-gray);">Age 3 and above</p>
                    </div>
                    <div style="display:flex; align-items:center; gap:15px;">
                        <button class="counter-btn" @click="if(adults > 1) adults--">-</button>
                        <span style="font-weight:800; font-size: 18px; min-width: 25px; text-align: center;" x-text="adults"></span>
                        <button class="counter-btn" @click="adults++">+</button>
                    </div>
                </div>
                <button class="btn-search" @click="showPassenger = false" style="margin-top:30px;">Confirm</button>
            </div>
        </div>
    </template>

    <template x-if="showSearch">
        <div class="modal-overlay" @click="showSearch = false">
            <div class="bottom-sheet" @click.stop>
                <div style="width: 40px; height: 5px; background: #e2e8f0; border-radius: 10px; margin: 0 auto 20px;"></div>
                <h3 style="margin-bottom: 20px; font-weight: 800; font-size: 18px;">Select Station</h3>
                <div style="max-height: 450px; overflow-y: auto; padding-right: 5px;">
                    <template x-for="station in stations">
                        <div @click="selectStation(station)" style="padding:16px 0; border-bottom:1px solid #f1f5f9; cursor:pointer; display: flex; justify-content: space-between; align-items: center; transition: 0.2s;">
                            <div>
                                <p style="font-weight:700;" x-text="station.name"></p>
                                <p style="font-size:12px; color:#64748b;" x-text="station.city"></p>
                            </div>
                            <span style="font-size: 11px; font-weight: 800; color: var(--primary-blue); background: var(--primary-light); padding: 4px 10px; border-radius: 8px;" x-text="station.code"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
function trainBooking() {
    return {
        showSearch: false, 
        showPassenger: false, 
        showCalendar: false,
        searchType: 'departure', 
        departure: 'Surabaya Gubeng', 
        destination: 'Malang', 
        adults: 1,
        
        // Initialize with actual Today's date
        selectedDay: new Date().getDate(), 
        selectedMonth: new Date().getMonth(), 
        selectedYear: new Date().getFullYear(),
        currentMonth: new Date().getMonth(), 
        currentYear: new Date().getFullYear(),
        
        monthNames: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
        stations: @json($stations->map(fn($s) => ['name' => $s->name, 'code' => $s->code, 'city' => $s->city])),
        
        get daysInMonth() { return Array.from({ length: new Date(this.currentYear, this.currentMonth + 1, 0).getDate() }, (_, i) => i + 1); },
        get blankDays() { return Array.from({ length: new Date(this.currentYear, this.currentMonth, 1).getDay() }, (_, i) => i); },
        
        changeMonth(step) { 
            this.currentMonth += step; 
            if(this.currentMonth > 11) { this.currentMonth = 0; this.currentYear++; }
            else if(this.currentMonth < 0) { this.currentMonth = 11; this.currentYear--; }
        },
        
        // Helper to check if a date is in the past
        isPastDate(day) {
            const date = new Date(this.currentYear, this.currentMonth, day);
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Reset time to start of day
            return date < today;
        },

        isDateSelected(day) { 
            return this.selectedDay === day && this.selectedMonth === this.currentMonth && this.selectedYear === this.currentYear; 
        },
        
        selectDate(day) { 
            if (this.isPastDate(day)) return; // Prevent selection of past dates
            this.selectedDay = day; 
            this.selectedMonth = this.currentMonth; 
            this.selectedYear = this.currentYear; 
            this.showCalendar = false; 
        },
        
        formatDateDisplay() { 
            const d = new Date(this.selectedYear, this.selectedMonth, this.selectedDay);
            return d.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' }); 
        },

        openStationModal(type) { 
            this.searchType = type; 
            this.showSearch = true; 
        },

        selectStation(s) { 
            if(this.searchType === 'departure') this.departure = s.name; 
            else this.destination = s.name; 
            this.showSearch = false; 
        },

        swapStations() { 
            [this.departure, this.destination] = [this.destination, this.departure]; 
        },

        searchSchedule() {
      
            const month = String(this.selectedMonth + 1).padStart(2, '0');
            const day = String(this.selectedDay).padStart(2, '0');
            const dateStr = `${this.selectedYear}-${month}-${day}`;
            
            const params = new URLSearchParams({
                date: dateStr, 
                dep: this.departure,
                dest: this.destination,
                pax: this.adults,
                type: 'Intercity'
            });


          window.location.href = "{{ route('train.search') }}?" + params.toString();
        }
    }
}
</script>
</body>
</html>