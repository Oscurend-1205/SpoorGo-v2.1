<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Commuter Line - SpoorGo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --spoor-blue: #154689;
            --spoor-blue-light: #1e40af;
            --spoor-orange: #ef845d;
            --glass: rgba(255, 255, 255, 0.95);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        body { background-color: #f0f4f8; display: flex; justify-content: center; }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        .app-shell {
            background-color: #ffffff;
            width: 100%;
            max-width: 420px;
            min-height: 100vh;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }

        /* SpoorGo Header */
        .header {
            background: linear-gradient(135deg, var(--spoor-blue) 0%, var(--spoor-blue-light) 100%);
            height: 240px;
            padding: 60px 25px;
            color: white;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }
        .header-top { display: flex; align-items: center; justify-content: space-between; }
        .header-top h1 { font-size: 22px; font-weight: 800; }
        .back-btn { background: rgba(255,255,255,0.2); width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; }

        /* Floating Input Card */
        .input-card {
            background: var(--glass);
            margin: -70px 20px 20px;
            border-radius: 24px;
            padding: 8px;
            box-shadow: 0 15px 35px rgba(21, 70, 137, 0.15);
            position: relative;
            z-index: 10;
            border: 1px solid rgba(255,255,255,0.5);
            backdrop-filter: blur(10px);
        }

        .input-row {
            padding: 16px 12px;
            display: flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            border-radius: 18px;
        }
        .input-row.active { background: #eff6ff; border: 1px solid #dbeafe; }
        
        .icon-wrap {
            width: 48px; height: 48px;
            background: white;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            color: var(--spoor-blue); font-size: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        
        .label-group p { font-size: 10px; color: var(--spoor-orange); font-weight: 800; text-transform: uppercase; margin-bottom: 2px; }
        .label-group h4 { font-size: 16px; color: var(--spoor-blue); font-weight: 700; }

        /* Swap Button */
        .btn-swap {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            width: 44px; height: 44px;
            background: var(--spoor-blue);
            color: white;
            border: 4px solid white;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 15px rgba(21, 70, 137, 0.2);
            z-index: 20;
            cursor: pointer;
        }

        /* Station List Area */
        .station-scroll { padding: 10px 25px 120px; }
        .station-card {
            display: flex; align-items: center; gap: 16px;
            padding: 16px;
            background: white;
            border-radius: 18px;
            margin-bottom: 12px;
            border: 1px solid #f1f5f9;
            cursor: pointer;
        }
        .station-card:active { background: #f0f7ff; }

        /* Floating Action Button */
        .action-container {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%); width: 100%; max-width: 420px;
            padding: 25px;
            background: linear-gradient(0deg, #ffffff 80%, rgba(255,255,255,0) 100%);
            z-index: 30;
        }
        .btn-confirm {
            width: 100%; background: var(--spoor-orange); color: white;
            padding: 20px; border: none; border-radius: 20px;
            font-weight: 800; font-size: 16px; cursor: pointer;
            box-shadow: 0 10px 25px rgba(239, 132, 93, 0.4);
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="spoorGoApp()" x-cloak>

    <div class="app-shell">
        <header class="header">
            <div class="header-top">
                <div class="back-btn" @click="window.location.href='{{ route('home') }}'">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <h1>SpoorGo</h1>
                <div style="width: 40px;"></div>
            </div>
            <p style="margin-top: 20px; font-weight: 500; opacity: 0.9;">Hello, where are you going today?</p>
        </header>

        <div class="input-card">
            <div class="input-row" :class="focusType === 'origin' ? 'active' : ''" @click="focusType = 'origin'">
                <div class="icon-wrap"><i class="fas fa-train-subway"></i></div>
                <div class="label-group">
                    <p>From Station</p>
                    <h4 x-text="origin.name || 'Select Departure'"></h4>
                </div>
            </div>

            <button class="btn-swap" @click="swap()">
                <i class="fas fa-retweet fa-rotate-90"></i>
            </button>

            <div class="input-row" :class="focusType === 'destination' ? 'active' : ''" @click="focusType = 'destination'">
                <div class="icon-wrap" style="color: var(--spoor-orange);"><i class="fas fa-location-dot"></i></div>
                <div class="label-group">
                    <p>Final Destination</p>
                    <h4 x-text="destination.name || 'Select Arrival'"></h4>
                </div>
            </div>
        </div>

        <div style="padding: 10px 25px;"><h3 style="font-size: 14px; font-weight: 800;">Station List</h3></div>

        <div class="station-scroll">
            <template x-for="st in stations" :key="st.code">
                <div class="station-card" @click="selectStation(st)">
                    <i class="fas fa-train" style="color: #cbd5e1;"></i>
                    <span style="font-weight: 700; font-size: 14px;" x-text="st.name"></span>
                </div>
            </template>
        </div>

        <div class="action-container" x-show="origin.code && destination.code">
            <button class="btn-confirm" @click="goSearch()">
                SEARCH TRAIN SCHEDULE
            </button>
        </div>
    </div>

    <script>
        function spoorGoApp() {
            return {
                origin: { name: '', code: '' },
                destination: { name: '', code: '' },
                focusType: 'origin',
                // Station list based on image layout
                stations: [
                    { name: 'PASARMINGGUBARU', code: 'PMB' },
                    { name: 'PASARSENEN', code: 'PSE' },
                    { name: 'BOGOR', code: 'BOO' },
                    { name: 'DEPOK', code: 'DPK' },
                    { name: 'MANGGARAI', code: 'MRI' },
                    { name: 'SURABAYA GUBENG', code: 'SGU' },
                    { name: 'MALANG', code: 'ML' },
                    { name: 'SIDOARJO', code: 'SDA' }
                ],
                // Select Station function
                selectStation(st) {
                    if (this.focusType === 'origin') {
                        this.origin = st;
                        this.focusType = 'destination'; // Auto-focus to destination
                    } else {
                        // Prevent origin and destination being the same
                        if(st.code === this.origin.code) return alert('Destination station cannot be the same as origin!');
                        this.destination = st;
                    }
                },
                // Swap position function
                swap() {
                    if(!this.destination.code) return;
                    let temp = this.origin;
                    this.origin = this.destination;
                    this.destination = temp;
                },
                // Search function
                goSearch() {
                    if(!this.origin.code || !this.destination.code) return;
                    
                    const params = new URLSearchParams({
                        dep: this.origin.name,
                        dest: this.destination.name,
                        date: new Date().toLocaleDateString('en-US', {day:'numeric', month:'short'}),
                        pax: 1
                    });
                    
                    params.append('type', 'Commuter');
                    window.location.href = "{{ route('train.search') }}?" + params.toString();
                }
            }
        }
    </script>
</body>
</html>